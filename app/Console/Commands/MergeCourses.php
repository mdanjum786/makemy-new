<?php

namespace App\Console\Commands;

use App\Models\Course;
use Illuminate\Console\Command;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MergeCourses extends Command
{
    protected $signature = 'courses:merge
        {--dry-run : Show what would be copied without changing anything}
        {--drop-old : After checking the copy, delete the old tables}
        {--force : Do not ask before deleting the old tables}';

    protected $description = 'Copy job guarantee courses and internships into the courses table';

    /** Old table => type, and the columns whose name changes. Every other column keeps its name. */
    private const SOURCES = [
        'job_guarantee_courses' => ['type' => Course::JOB_GUARANTEE, 'rename' => ['fees' => 'price']],
        'internship_programs' => ['type' => Course::INTERNSHIP, 'rename' => ['title' => 'name', 'banner_image' => 'feature_image', 'fee' => 'price']],
    ];

    private const LINKED = ['internship_enrollments', 'internship_certificates'];

    public function handle(): int
    {
        if (!Schema::hasColumn('courses', 'legacy_id')) {
            $this->error('The courses table is not ready. Run "php artisan migrate" first.');
            return self::FAILURE;
        }

        $dry = (bool) $this->option('dry-run');

        DB::transaction(function () use ($dry) {
            foreach (self::SOURCES as $table => $source) {
                $this->copy($table, $source, $dry);
            }
            if (!$dry) {
                $this->link();
            }
        });

        if ($dry) {
            $this->info('Dry run: nothing was changed.');
            return self::SUCCESS;
        }

        if ($problems = $this->problems()) {
            foreach ($problems as $problem) {
                $this->error($problem);
            }
            $this->error('The old tables were kept.');
            return self::FAILURE;
        }
        $this->info('Checked: every course, enrolment and certificate is in place.');

        return $this->option('drop-old') ? $this->dropOld() : self::SUCCESS;
    }

    /** Copies the rows that are not in courses yet, so the command is safe to run again. */
    private function copy(string $table, array $source, bool $dry): void
    {
        if (!Schema::hasTable($table)) {
            $this->line("$table: already removed");
            return;
        }

        $done = DB::table('courses')->where('type', $source['type'])->whereNotNull('legacy_id')->pluck('legacy_id');
        $rows = DB::table($table)->whereNotIn('id', $done)->orderBy('id')->get();
        $columns = array_flip(Schema::getColumnListing('courses'));

        foreach ($rows as $row) {
            $new = ['type' => $source['type'], 'legacy_id' => $row->id];
            foreach ((array) $row as $column => $value) {
                $column = $source['rename'][$column] ?? $column;
                if ($column === 'id') {
                    continue;
                }
                if (!isset($columns[$column])) {
                    throw new \RuntimeException("$table.$column has no place in the courses table.");
                }
                $new[$column] = $value;
            }
            $this->line("$table #{$row->id}: {$new['name']}");
            if (!$dry) {
                DB::table('courses')->insert($new);
            }
        }
        $this->info("$table: {$rows->count()} to copy, {$done->count()} copied earlier");
    }

    /** Points enrolments and certificates at the internship's new row. */
    private function link(): void
    {
        $ids = DB::table('courses')->where('type', Course::INTERNSHIP)->whereNotNull('legacy_id')->pluck('id', 'legacy_id');
        foreach (self::LINKED as $table) {
            if (!Schema::hasColumn($table, 'internship_program_id')) {
                continue;
            }
            foreach ($ids as $old => $new) {
                DB::table($table)->where('internship_program_id', $old)->whereNull('course_id')->update(['course_id' => $new]);
            }
        }
    }

    private function problems(): array
    {
        $problems = [];
        foreach (self::SOURCES as $table => $source) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            $copied = DB::table('courses')->where('type', $source['type'])->pluck('legacy_id')->filter();
            $missing = DB::table($table)->whereNotIn('id', $copied)->count();
            if ($missing) {
                $problems[] = "$table: $missing rows are not in courses.";
            }
        }
        foreach (self::LINKED as $table) {
            $missing = DB::table($table)->whereNotIn('course_id', DB::table('courses')->where('type', Course::INTERNSHIP)->select('id'))
                ->orWhereNull('course_id')->count();
            if ($missing) {
                $problems[] = "$table: $missing rows have no matching internship.";
            }
        }
        return $problems;
    }

    private function dropOld(): int
    {
        if (!$this->option('force') && !$this->confirm('Delete the tables job_guarantee_courses and internship_programs? Make a backup first.')) {
            $this->line('The old tables were kept.');
            return self::SUCCESS;
        }

        foreach (self::LINKED as $name) {
            if (!Schema::hasColumn($name, 'internship_program_id')) {
                continue;
            }
            foreach (Schema::getForeignKeys($name) as $key) {
                if ($key['columns'] === ['internship_program_id']) {
                    Schema::table($name, fn (Blueprint $table) => $table->dropForeign($key['name']));
                }
            }
            foreach (Schema::getIndexes($name) as $index) {
                if (in_array('internship_program_id', $index['columns'], true)) {
                    Schema::table($name, fn (Blueprint $table) => $table->dropIndex($index['name']));
                }
            }
            Schema::table($name, fn (Blueprint $table) => $table->dropColumn('internship_program_id'));
        }
        foreach (array_keys(self::SOURCES) as $table) {
            Schema::dropIfExists($table);
        }
        $this->info('The old tables are deleted. All courses are now in the courses table.');
        return self::SUCCESS;
    }
}
