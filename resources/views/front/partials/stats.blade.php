<section class="stat-band"><div class="container"><dl class="stats row g-4 mb-0">
    @foreach([['500+', 'associated companies'], ['45 to 90 days', 'course length'], ['₹0', 'offline registration'], ['2021', 'founded in Noida']] as [$number, $label])
    <div class="col-6 col-lg-3"><dd>{{ $number }}</dd><dt>{{ $label }}</dt></div>
    @endforeach
</dl></div></section>
