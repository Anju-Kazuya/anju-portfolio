jQuery(function($) {
  // -------------------------------
  // ハンバーガーメニュー
  // -------------------------------
  const ham = $('#js-hamburger');
  const nav = $('#js-nav');
  const ul = $('#js-ul');
  const header = $('#js-header');

  ham.on('click', function() {
    $(this).toggleClass('active');
    nav.toggleClass('active');
    ul.toggleClass('active');
  });

  // -------------------------------
  // ロード時のアニメーション
  // -------------------------------
  $(window).on('load', function() {
    // header
    $('.l-header__wrapper').css({
      opacity: 1,
      transform: 'translateY(0)'
    });

    // FV
    setTimeout(function(){
      $('.l-header__container').css({
        opacity: 1,
        transform: 'translateY(0)'
      });
    }, 600);

    // inner（画面幅による変化）
    setTimeout(function(){
      const winW = $(window).width();
      let translateValue = '-50%';
      if (winW <= 620) translateValue = '-75%';

      $('.l-header__inner').css({
        opacity: 1,
        transform: `translateY(${translateValue})`
      });
    }, 1000);
  });

  // -------------------------------
  // スクロールで要素をフェードイン
  // -------------------------------
  $(window).on('scroll', function() {
    $('.l-main__about--title, .l-main__about--wrapper, .l-main__works--wrapper, .l-main__contact')
      .each(function() {
        const elemPos = $(this).offset().top;
        const scroll = $(window).scrollTop();
        const windowHeight = $(window).height();
        if (scroll > elemPos - windowHeight + windowHeight / 5) {
          $(this).addClass('is-visible');
        }
      });
  });

  // -------------------------------
  // スクロールでヘッダー固定（スマホ時のみ）
  // -------------------------------
  $(window).on('scroll', function() {
    const mq = window.matchMedia('(max-width: 769px)');
    if (mq.matches) {
      header.addClass('fixed');
    } else {
      header.removeClass('fixed');
    }
  });
});
