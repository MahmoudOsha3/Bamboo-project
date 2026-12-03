<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col footer-info">
                <h4>{{ __('site.f_info') }}</h4>
                <ul>
                    @foreach ($data['footer']['info'] as $k)
                        <li><a href="#">{{ __("site.info_links.$k") }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="footer-col footer-cats">
                <h4>{{ __('site.f_categories') }}</h4>
                <ul>
                    @foreach ($data['footer']['categories'] as $k)
                        <li><a href="#">{{ __("site.cat_links.$k") }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="footer-col footer-about">
                <a class="logo logo-light" href="{{ route('home') }}">{{ __('site.brand') }}</a>
                <p>{{ __('site.f_about') }}</p>
                <div class="social">
                    <a href="#" aria-label="Facebook"><svg class="i"><use href="#i-facebook"/></svg></a>
                    <a href="#" aria-label="Twitter"><svg class="i"><use href="#i-twitter"/></svg></a>
                    <a href="#" aria-label="YouTube"><svg class="i"><use href="#i-youtube"/></svg></a>
                </div>
            </div>

            <div class="footer-col footer-touch">
                <h4>{{ __('site.f_touch') }}</h4>
                <p>{{ __('site.phone') }} <bdi dir="ltr">+(406) 555-0120</bdi><br>{{ __('site.email') }} <bdi dir="ltr">support@example.com</bdi></p>
                <p class="address">{{ __('site.address') }}</p>
            </div>
        </div>

        <div class="footer-bottom">
            <p>{!! __('site.copyright', [
                'year'   => date('Y'),
                'brand'  => '<a href="'.route('home').'">'.e(__('site.brand')).'</a>',
                'studio' => '<a href="#">Mahmoud Abdelrahim</a>',
            ]) !!}</p>
            <div class="payments" dir="ltr" aria-hidden="true">
                <span>VISA</span><span>MC</span><span>AMEX</span><span>DISC</span><span>BTC</span><span>PP</span>
            </div>
        </div>
    </div>
</footer>
