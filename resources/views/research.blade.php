<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Research — NASA NEO Analysis</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.scss', 'resources/css/research/research.scss', 'resources/js/app.js'])
</head>
<body>
    <div class="research-page">

        <header class="research-header">
            <a href="{{ url('/') }}" class="research-header__title">NASA NEO Analysis</a>
        </header>

        <main class="research-content">

            <h1 class="research-content__title">The Research</h1>

            {{-- ============================================= --}}
            {{-- CATEGORY 1: DISTANCE & SPEED --}}
            {{-- ============================================= --}}
            <section class="research-category">
                <h2 class="research-category__title">Distance &amp; Speed</h2>

                <div class="research-question">
                    <h3 class="research-question__title">Is there a relationship between distance and relative velocity?</h3>

                    <div class="research-plot">
                        <iframe src="{{ asset('interactive_plots/Distance vs Speed at close approach.html') }}" frameborder="0"></iframe>
                    </div>

                    <p class="research-question__answer">
                        No meaningful correlation was found (r ≈ -0.007) across the full dataset,
                        confirmed visually with a scatter plot showing no discernible pattern. How
                        close an object passes appears unrelated to how fast it's moving — this
                        likely reflects that approach speed is driven by an asteroid's own orbital
                        shape, not by the specific geometry of a given Earth encounter.
                    </p>
                </div>

                <div class="research-question">
                    <h3 class="research-question__title">What does the distribution of close-approach distances look like?</h3>

                    <div class="research-plot research-plot--wide">
                        <iframe src="{{ asset('interactive_plots/Distribution of close-approach distances.html') }}" frameborder="0"></iframe>
                    </div>

                    <div class="research-plot">
                        <iframe src="interactive_plots/Bin count vs distance — checking if it follows r² scaling.html" frameborder="0"></iframe>
                    </div>

                    <p class="research-question__answer">
                        Frequency increases somewhat steadily from close-in (~620 approaches in the
                        nearest bin) to the 0.05 AU boundary (~1,250 approaches in the farthest bin).
                        Testing this against a proper r² geometric prediction showed the real data
                        grows faster than pure geometry would predict, especially at small distances.
                        A more likely explanation is that close approaches receive disproportionate
                        tracking and confirmation attention, making them relatively overrepresented
                        compared to a purely random-geometry expectation.
                    </p>
                </div>

                <div class="research-question">
                    <h3 class="research-question__title">How many objects passed closer than the Moon, or closer than geostationary satellites?</h3>


                    <p class="research-question__answer">
                        1,712 objects (3.35%) passed closer than the Moon's average distance
                        (~0.00257 AU). Only 55 objects (0.11%) passed within geostationary
                        satellite altitude (~0.00017 AU) — a genuinely rare, closely-tracked group.
                        Every one of these 55 objects is small (high h, no measured diameter),
                        consistent with the idea that a large object on a trajectory this close
                        would already be a well-known, tracked body long before its approach.
                    </p>
                </div>

                <div class="research-question">
                    <h3 class="research-question__title">What are the fastest and slowest recorded relative velocities?</h3>

                    <div class="research-plot">
                        <iframe src="{{ asset('interactive_plots/Size (h) vs Relative Velocity.html') }}" frameborder="0"></iframe>
                    </div>

                    <p class="research-question__answer">
                        Slowest approaches ranged from ~0.07 to 0.28 km/s (at distances of
                        0.024–0.047 AU). Fastest approaches ranged from ~40.5 to 42.9 km/s (at
                        distances of 0.012–0.049 AU). Checking correlation within the top/bottom
                        50 by speed revealed a real, moderate negative relationship in both groups
                        that the full-dataset correlation does not show — suggesting the
                        distance-speed relationship may only emerge at the statistical extremes.
                        The single fastest object in the dataset (42.9 km/s) is the comet
                        "1999 J6", plausibly explained by comets generally having more eccentric
                        orbits than typical asteroids.
                    </p>

                    <p class="research-question__answer">
                        The scatter plot confirms the r = -0.41 correlation: there's a visible downward 
                        trend, with larger objects (lower h, left side) reaching higher velocities 
                        (up to 40+ km/s) and smaller objects (higher h, right side) clustering mostly 
                        under 15-20 km/s.

                        The relationship isn't a tight line — it's more of a fan shape. Large objects 
                        show a wide spread of possible speeds (both slow and very fast), while small 
                        objects are heavily concentrated at lower speeds with few fast outliers. This 
                        suggests being large doesn't guarantee high speed, but being small does seem 
                        to make a very fast approach less likely.
                    </p>

                    <p class="research-question__answer">
                        ### Caveat on the h vs v_rel relationship <br>

                        This pattern is more likely a detection-bias artifact than a real physical 
                        relationship. Small, fast-moving objects are the hardest category to detect — 
                        they're only bright enough to spot when very close to Earth, and high speed 
                        shortens the window available to catch and confirm them. Large objects don't 
                        suffer this limitation, since they're detectable from farther away regardless 
                        of speed. So the dataset likely underrepresents fast-moving small asteroids, 
                        rather than showing that small asteroids are actually slower on average.
                    </p>
                </div>

                <div class="research-question">
                    <h3 class="research-question__title">Does relative velocity have a typical range?</h3>

                    <div class="research-plot">
                        <iframe src="{{ asset('interactive_plots/Distribution of Relative Velocity.html') }}" frameborder="0"></iframe>
                    </div>

                    <p class="research-question__answer">
                        Yes, but with meaningful spread. Mean = 10.30 km/s, median = 9.31 km/s,
                        std = 5.27 km/s, with the middle 50% of values falling between 6.57 and
                        13.00 km/s. The distribution is right-skewed — a peak around 8-10 km/s
                        with a long tail out to 40+ km/s — meaning the mean is pulled upward by a
                        minority of fast outliers, and the median is the more representative
                        "typical" value.
                    </p>
                </div>
            </section>

            {{-- ============================================= --}}
            {{-- CATEGORY 2: SIZE-RELATED --}}
            {{-- ============================================= --}}
            <section class="research-category">
                <h2 class="research-category__title">Size-Related</h2>

                <div class="research-question">
                    <h3 class="research-question__title">Is there a relationship between size (h) and distance?</h3>

                    <div class="research-plot">
                        <iframe src="{{ asset('interactive_plots/h vs Distance — Are Bigger Objects Only Detected Farther Away.html') }}" frameborder="0"></iframe>
                    </div>

                    <p class="research-question__answer">
                        A moderate correlation was found (r = -0.323): larger objects tend to be
                        detected across the full distance range including far out, while smaller
                        objects tend to only be detected when close. This lines up directly with
                        the Moon/geostationary threshold finding, where every one of the 55
                        closest-approaching objects was small. Large objects are bright enough to
                        spot from far away, while small objects are essentially invisible until
                        they're already close.
                    </p>
                </div>

                <div class="research-question">
                    <h3 class="research-question__title">Does the h size proxy actually hold up against real measured diameters?</h3>

                    <div class="research-plot">
                        <iframe src="{{ asset('interactive_plots/h vs Diameter - does the Size Proxy Hold Up.html') }}" frameborder="0"></iframe>
                    </div>

                    <div class="research-plot">
                        <iframe src="{{ asset('interactive_plots/h vs Diameter (log scale) — Does the Size Proxy Hold Up.html') }}" frameborder="0"></iframe>
                    </div>

                    <p class="research-question__answer">
                        Yes, strongly. For the ~1,500 rows with actual measured diameter data, h
                        and diameter show a strong negative relationship. Plotted with diameter on
                        a log scale, it becomes a clean, tight straight line — confirming that h
                        behaves exactly as expected for a logarithmic size proxy. This validates
                        using h as a stand-in for size throughout the rest of the analysis.
                    </p>
                </div>
            </section>

            {{-- ============================================= --}}
            {{-- CATEGORY 3: UNCERTAINTY & TRACKING QUALITY --}}
            {{-- ============================================= --}}
            <section class="research-category">
                <h2 class="research-category__title">Uncertainty &amp; Tracking Quality</h2>

                <div class="research-question">
                    <h3 class="research-question__title">Which objects have the most uncertain approach times, and why?</h3>

                    <p class="research-question__answer">
                        The 20 approaches with the highest timing uncertainty all cluster tightly
                        around ~10 days of uncertainty — a surprisingly narrow band, suggesting a
                        practical reporting ceiling rather than these being individually the
                        "worst" cases. These high-uncertainty approaches span both the far past
                        and far future, and mostly have low orbit_id values (objects whose orbits
                        have only been refined a handful of times) along with moderate-to-high h
                        values. High timing uncertainty appears driven by a combination of limited
                        observation history and temporal distance from the present. <br> <br>
                        Overall: high timing uncertainty is driven by a combination of limited 
                        observation history (few orbit refinements) and temporal distance from the 
                        present (both past and future), not by any single dominant factor.
                    </p>
                </div>
            </section>

            {{-- ============================================= --}}
            {{-- CATEGORY 4: FREQUENCY & TIME PATTERNS --}}
            {{-- ============================================= --}}
            <section class="research-category">
                <h2 class="research-category__title">Frequency &amp; Time Patterns</h2>

                <div class="research-question">
                    <h3 class="research-question__title">Has the number of recorded close approaches increased over time?</h3>

                    <div class="research-plot">
                        <iframe src="{{ asset('interactive_plots/Close Approaches Over Time.html') }}" frameborder="0"></iframe>
                    </div>

                    <p class="research-question__answer">
                        Yes, dramatically — but the shape reveals more than the increase itself.
                        The data shows a flat baseline (~100-150/year) from 1900 through roughly
                        2000, a sharp rise peaking near the present, and then a sudden drop back
                        to baseline from roughly 2030 onward, staying flat through 2200. The rise
                        matches an expected detection-technology story. The post-2030 drop is not
                        a real decline in asteroid activity — NASA can only forecast a future
                        close approach for an asteroid whose orbit is already well-determined,
                        meaning already discovered. The dataset simply cannot contain future close
                        approaches for asteroids not yet found.
                    </p>
                </div>

                <div class="research-question">
                    <h3 class="research-question__title">Are there seasonal patterns in detection?</h3>

                    <div class="research-plot">
                        <iframe src="{{ asset('interactive_plots/Close Approaches by Month (2000-2026).html') }}" frameborder="0"></iframe>
                    </div>

                    <p class="research-question__answer">
                        Yes. Restricting to 2000-2026, close approaches are recorded noticeably
                        less often from May through August compared to September through February,
                        peaking sharply in October. Since asteroids have no reason to follow
                        Earth's calendar, this is best explained by observing conditions — major
                        survey telescopes are concentrated in specific regions where seasonal
                        weather (such as summer monsoon season) reduces the number of clear
                        observing nights during exactly that window.
                    </p>
                </div>
            </section>

        </main>

    </div>
</body>
</html>