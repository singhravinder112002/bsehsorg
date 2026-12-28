<footer class="footer">
    <div class="container">
        <div class="row">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="javascript:;" target="_self">About Board</a></li>
                <li><a href="javascript:;" target="_self">Administration</a></li>
                <li><a href="" target="_self">Download Forms</a></li>
                <li><a href="" target="_self">Act &amp; Rules</a></li>
                <li><a href="" target="_self">Affiliation</a></li>
                <li><a href="" target="_self">E-Services</a></li>
                <li><a href="" target="_self">Gallery</a></li>
                <li><a href="result.php" target="_blank">Results</a></li>
                <li><a href="" target="_self">Tenders</a></li>
                <li><a href="" target="_self">Contact Us</a></li>
            </ul>
        </div>
    </div>


    <div class="footer-bottom nav-down">
        <div class="container">
            <p>© 2025 Board of School Education Haryana All Rights Reserved 
            </p>
        </div>
    </div>
</footer>

<!-- Scroll to top -->
<a href="javascript:;" class="scroll-top" style="display: none;">
    <i class="fa fa-chevron-up" aria-hidden="true"></i>
</a>

<!-- jQuery -->
<script src="./index_files/jquery-3.4.1.min.js.download" integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo=" crossorigin="anonymous"></script>

<!-- Bootstrap JS -->
<script defer src="./index_files/bootstrap.min.js.download"></script>

<!-- Select2 JS -->
<script defer src="./index_files/select2.min.js.download"></script>

<!-- Masonry JS -->
<script defer src="./index_files/masonry.pkgd.min.js.download"></script>

<!-- Match Height JS -->
<script defer src="./index_files/matchHeight-min.js.download"></script>

<!-- Bxslider JS -->
<script defer src="./index_files/bxslider.min.js.download"></script>

<!-- Waypoints JS -->
<script defer src="./index_files/waypoints.min.js.download"></script>

<!-- Counter Up JS -->
<script defer src="./index_files/counterup.min.js.download"></script>

<!-- Magnific Popup JS -->
<script defer src="./index_files/magnific-popup.min.js.download"></script>

<!-- Owl Carousel JS -->
<script defer src="./index_files/owl.carousel.min.js.download"></script>

<!-- Modernizr JS -->
<script defer src="./index_files/modernizr.custom.js.download"></script>

<!-- Custom Newsbox JS -->
<script defer src="./index_files/jquery.bootstrap.newsbox.min.js.download"></script>

<script type="text/javascript">
    $(function () {
        $(".news-home").bootstrapNews({
            newsPerPage: 13,
            autoplay: false,
            pauseOnHover: true,
            direction: 'up',
            newsTickerInterval: 20000
        });
    });
</script>

<script>
    $(window).scroll(function () {
        if ($(this).scrollTop() > 150) {
            $(".navbar-me").addClass("fixed-me");
        } else {
            $(".navbar-me").removeClass("fixed-me");
        }
    });
</script>

<script>
    // Hide Footer on Scroll Down
    var didScroll;
    var lastScrollTop = 0;
    var delta = 4;
    var navbarHeight = $('footer').outerHeight();

    $(window).scroll(function () {
        didScroll = true;
    });

    setInterval(function () {
        if (didScroll) {
            hasScrolled();
            didScroll = false;
        }
    }, 90);

    function hasScrolled() {
        var st = $(this).scrollTop();
        if (Math.abs(lastScrollTop - st) <= delta) return;

        if (st > lastScrollTop && st > navbarHeight) {
            $('.footer-bottom').removeClass('nav-down').addClass('nav-up');
        } else {
            if (st + $(window).height() < $(document).height()) {
                $('.footer-bottom').removeClass('nav-up').addClass('nav-down');
            }
        }

        lastScrollTop = st;
    }
</script>

<script>
    (function ($) {
        $(function () {
            // Append the mobile nav icon
            $('.nav').append($('<div class="nav-mobile"></div>'));

            // Add <span> to every .nav-item having a <ul>
            $('.nav-item').has('ul').prepend('<span class="nav-click"><i class="nav-arrow"></i></span>');

            // Click to reveal the nav
            $('.nav-mobile').click(function () {
                $('.nav-list').toggle();
            });

            // Toggle nested nav
            $('.nav-list').on('click', '.nav-click', function () {
                $(this).siblings('.nav-submenu').toggle();
                $(this).children('.nav-arrow').toggleClass('nav-rotate');
            });
        });
    })(jQuery);
</script>

<script defer src="./index_files/custom.js.download"></script>

<script>
    $('document').ready(function () {
        $('body').css('top', '0');
        $('#google_translate_element').on("click", function () {
            $('body').css('top', '0');
            $("iframe").contents().find(".goog-te-menu2-item div, .goog-te-menu2 *").css({
                'color': '#544F4B',
                'font-family': 'Roboto',
                'width': '100%'
            });

            $("iframe").contents().find('.goog-te-menu2').css({
                'padding': '0px',
                'border': 'none',
                'height': '100%',
                'width': '100%',
                'overflow-y': 'scroll'
            });

            $("iframe").contents().find('.goog-te-menu2-item div').css('padding', '10px');
            $("iframe").contents().find('.goog-te-menu2-item').css('width', '100%');
            $("iframe").contents().find('td').css('width', '100%');

            $("iframe").contents().find(".goog-te-menu2-item div").hover(function () {
                $(this).css('background-color', '#17A43B').find('span.text').css('color', 'white');
            }, function () {
                $(this).css('background-color', 'white').find('span.text').css('color', '#544F4B');
            });

            $(".goog-te-menu-frame").css({
                'height': '40%',
                'width': '20%',
                'top': '0px',
                'overflow-y': 'scroll',
                'padding-top': '50px',
                'box-shadow': '0 16px 24px 2px rgba(0,0,0,0.14), 0 6px 30px 5px rgba(0,0,0,0.12), 0 8px 10px -5px rgba(0,0,0,0.3)'
            });
        });
    });
</script>
