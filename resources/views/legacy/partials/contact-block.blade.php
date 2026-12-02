@php $s = \App\Models\Setting::all_(); $tel = preg_replace('/[^0-9+]/', '', $s['phone']); @endphp
        <div class="row">
          <div class="wow animate__animated animate__fadeIn col-md-7">
            <div class="ratio ratio-16x9">
              <iframe src="{{ $s['maps_embed'] }}" style="border: 0" allowfullscreen="" loading="lazy" class="mt-5"
                referrerpolicy="no-referrer-when-downgrade" title="{{ __('STOA Travel konumu') }}"></iframe>
            </div>
          </div>
          <div class="wow animate__animated animate__fadeInLeft col-md-5 mt-5">
            <div class="row">
              <div class="text-center col-md-12 mt-5">
                <div class="adress">
                  <h3 class="content-text" style="color: gray">
                    <span><i class="la la-map-pin" style="color: #872828; font-size: 2.1rem"></i></span>
                    {{ __('Adres') }}
                  </h3>
                  @foreach (preg_split('/\R/', trim($s['address'])) as $line)
                    <p class="content-text h4">{{ $line }}</p>
                  @endforeach
                </div>
              </div>
              <div class="text-center col-md-12 mt-5">
                <div class="phone">
                  <h3 class="content-text" style="color: gray">
                    <span><i class="la la-phone" style="color: #872828; font-size: 2.1rem"></i></span>
                    {{ __('Telefon') }}
                  </h3>
                  <p class="content-text h4"><a href="tel:{{ $tel }}">{{ $s['phone'] }}</a></p>
                </div>
              </div>
              <div class="text-center col-md-12 mt-5">
                <div class="email">
                  <h3 class="content-text" style="color: gray">
                    <span><i class="la la-envelope" style="color: #872828; font-size: 2.1rem"></i></span>
                    {{ __('E-posta') }}
                  </h3>
                  <p class="content-text h4"><a href="mailto:{{ $s['email'] }}">{{ $s['email'] }}</a></p>
                </div>
              </div>
            </div>
          </div>
        </div>
