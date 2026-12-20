    <!-- Google AdSense Account Verification -->
    <meta name="google-adsense-account" content="ca-pub-4764950179214862">

    <!-- Google Tag Manager / Google tag -->
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-WWT7WHX8"></script>
    <!-- Non-blocking In-Memory Analytics Stubs (other scripts deferred until interaction/idle) -->
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-HJB2ZSDHW9');

      !function(f,b,e,v,n,t,s){
        if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];
      }(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
      fbq('init', '1812868493215953');
      fbq('track', 'PageView');

      (function() {
        var loaded = false;
        function injectScript(src, crossOrigin) {
          var s = document.createElement('script');
          s.async = true;
          if (crossOrigin) s.crossOrigin = crossOrigin;
          s.src = src;
          document.head.appendChild(s);
        }
        function loadThirdParty() {
          if (loaded) return;
          loaded = true;
          injectScript('https://www.googletagmanager.com/gtag/js?id=G-HJB2ZSDHW9');
          injectScript('https://connect.facebook.net/en_US/fbevents.js');
          injectScript('https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4764950179214862', 'anonymous');
        }
        ['scroll', 'touchstart', 'mousemove', 'keydown', 'click'].forEach(function(evt) {
          window.addEventListener(evt, loadThirdParty, { once: true, passive: true });
        });
        window.addEventListener('load', function() {
          if ('requestIdleCallback' in window) {
            requestIdleCallback(function() { setTimeout(loadThirdParty, 2500); });
          } else {
            setTimeout(loadThirdParty, 3500);
          }
        }, { once: true });
      })();
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=1812868493215953&ev=PageView&noscript=1"
    /></noscript>
