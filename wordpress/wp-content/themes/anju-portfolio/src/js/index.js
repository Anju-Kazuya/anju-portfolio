window.addEventListener("load", () => {
    //ハンバーガーメニュー
    const ham = document.querySelector('#js-hamburger'); //js-hamburgerの要素を取得し、変数hamに格納
    const nav = document.querySelector('#js-nav'); //js-navの要素を取得し、変数navに格納
    const ul = document.querySelector('#js-ul'); //js-ulの要素を取得し、変数navに格納
    const header = document.querySelector("#js-header");

    // ロード時のアニメーション
    $(function(){
        // まずheaderを表示
        $('.l-header__wrapper').css({
          opacity: 1,
          transform: 'translateY(0)'
        });
      
        // 1秒後にFVを表示
        setTimeout(function(){
          $('.l-header__container').css({
            opacity: 1,
            transform: 'translateY(0)'
          });
        }, 600); // ← 表示までの遅延（0.5秒）

        // setTimeout(function(){
        //     $('.l-header__inner').css({
        //       opacity: 1,
        //       transform: 'translateY(-50%)'
        //     });
        // }, 1000); // ← 表示までの遅延（1秒）

        setTimeout(function(){
            // 現在の画面幅を取得
            const winW = $(window).width();
            let translateValue = '-50%';
          
            // 430px以下の時だけ値を変更
            if (winW <= 620) {
              translateValue = '-75%';
            }
          
            $('.l-header__inner').css({
              opacity: 1,
              transform: `translateY(${translateValue})`
            });
          }, 1000);
    });

    // スクロールで要素をフェードイン
    $(function() {
        $(window).on('scroll', function() {
          $('.l-main__about--title, .l-main__about--wrapper, .l-main__works--wrapper, .l-main__contact').each(function() {
            const elemPos = $(this).offset().top;    // 要素の位置
            const scroll = $(window).scrollTop();    // スクロール位置
            const windowHeight = $(window).height(); // 画面の高さ
      
            // 要素が画面の下から80%くらいの位置に来たら表示
            if (scroll > elemPos - windowHeight + windowHeight / 5) {
              $(this).addClass('is-visible');
            }
        });
    });
    });

    ham.addEventListener('click', function () { //ハンバーガーメニューをクリックしたら
        ham.classList.toggle('active'); // ハンバーガーメニューにactiveクラスを付け外し
        nav.classList.toggle('active'); // ナビゲーションメニューにactiveクラスを付け外し
        ul.classList.toggle('active'); // ulにactiveクラスを付け外し
    });

    //スクロールでヘッダー固定
    window.addEventListener("scroll", () => {
        const mq = window.matchMedia('(max-width: 769px)');

        function toggleHeader(e) {
            if (e.matches) {
              header.classList.add('fixed');
            } else {
              header.classList.remove('fixed');
            }
          }
        
        toggleHeader(mq);
        mq.addEventListener('change', toggleHeader);
    });
});