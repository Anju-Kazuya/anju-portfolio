<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <link rel="stylesheet" href="https://unpkg.com/ress@4.0.0/dist/ress.min.css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/src/css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <header class="l-header">
        <div class="l-header__wrapper" id="js-header">
            <div class="l-header__title">
                <a href="#" class="l-header__title--link">
                    Anju Kazuya
                </a>
            </div>
            <nav class="l-header__nav" id="js-nav">
                <ul class="l-header__nav--list c-nav" id="js-ul">
                    <li class="l-header__nav--item"><a href="#about" class="l-header__nav--link">About</a></li>
                    <li class="l-header__nav--item"><a href="#works" class="l-header__nav--link">Works</a></li>
                    <li class="l-header__nav--item"><a href="#contact" class="l-header__nav--link">Contact</a></li>
            </nav>
            <button class="c-header__hamburger c-hamburger"id="js-hamburger">
                <span></span>
                <span></span>
            </button>
        </div>

        <div class="l-header__container">
            <div class="l-header__content">
                <div class="l-header__inner">
                    <h1 class="l-header__name">Anju <br>Kazuya<br></h1>
                    <p class="l-header__name--sub">Portfolio Site</p>
                    <p class="l-header__scroll">Scroll <span class="l-header__arrow c-arrow"></span></p>
                </div>
            </div>
            <div class="l-header__wrap">
                <img src="<?php echo get_template_directory_uri(); ?>/src/img/headerImg.png" alt="ヘッダー画像" class="l-header__img">
            </div>
        </div>
    </header>
    
    <main class="l-main">
        <section class="l-main__about" id="about">
            <h2 class="l-main__about--title c-section">About</h2>
            <div class="l-main__about--wrapper">
                <div class="l-main__about--img">
                    <img src="<?php echo get_template_directory_uri(); ?>/src/img/aboutImg.png" alt="プロフィール画像" class="l-main__about--profile">
                </div>
                <div class="l-main__about--text">
                    <h3 class="l-main__about--name">安重 一弥<span class="c-discription">あんじゅう かずや</span></h3>
                    <p class="l-main__about--description">
                        1996年、青森県八戸市出身
                        
                        高校卒業後、8年間畜産業界にて飼料製造・販売会社に従事していました。
                        その後上京し、SES企業にて2年間フロントエンドエンジニア・PMOとして製作・開発案件に参画後、独立致しました。
                    </p>
                </div>
            </div>
            <img src="<?php echo get_template_directory_uri(); ?>/src/img/Polygon_1.png" alt="図形" class="c-polygon">
        </section>
        <section class="l-main__works" id="works">
            <div class="l-main__works--wrapper">
                <h2 class="l-main__works--title c-section">Works</h2>
                <div class="l-main__works--container">
                    <div class="l-main__works--item">
                        <a href="https://revolution.aglead-iwate.com/"><img src="<?php echo get_template_directory_uri(); ?>/src/img/agreedImg.png" alt="作品" class="l-main__works--img"></a>
                        <h3 class="l-main__works--name">株式会社アグリード岩手<span> 様</span></h3>
                        <h4 class="l-main__works--role">担当業務</h4>
                        <p class="l-main__works--roleDescription">コーディング / jQueryプログラミング / WordPress実装 / サイトリリース</p>
                        <p class="l-main__works--description">FVのアニメーション、ヘッダー追従機能、セクション毎のフェードアップなどのUIを実装しました。
                            また、WordPressも実装し、リリース作業まで担当しました。
                        </p>
                    </div>
                    <div class="l-main__works--item">
                        <a href="https://daikichikensetsu.jp/"><img src="<?php echo get_template_directory_uri(); ?>/src/img/daikichiImg.png" alt="作品" class="l-main__works--img"></a>
                        <h3 class="l-main__works--name">有限会社大吉建設<span> 様</span></h3>
                        <h4 class="l-main__works--role">担当業務</h4>
                        <p class="l-main__works--roleDescription">コーディング / jQueryプログラミング</p>
                        <p class="l-main__works--description">
                            ホーム画面、お知らせ、コンセプトのページのコーディングをし、jQueryでフェードアップ、ハンバーガーメニューの実装をしました。
                        </p>
                    </div>
                    <div class="l-main__works--item">
                        <a href="https://gorilla.clinic/operation/epilation/lp/008/b/?utm_source=google&utm_medium=cpc&utm_campaign=nber_22278186880_178421326787&utm_term=%E3%82%B4%E3%83%AA%E3%83%A9%E3%82%AF%E3%83%AA%E3%83%8B%E3%83%83%E3%82%AF_e&utm_content=771772187897&argument=crQCtez5&dmai=a67c00ed2a44bb&gad_source=1&gad_campaignid=22278186880&gbraid=0AAAAA-wChypZXafPwrJxbJv5Sk_hQ01Ep&gclid=Cj0KCQjwrojHBhDdARIsAJdEJ_cRiuBKFEiGD-PDdX5eHBH-ecZrYFKXDq2y4A2FELYXRBZcsQV0E88aAkL4EALw_wcB">
                            <img src="<?php echo get_template_directory_uri(); ?>/src/img/goliraImg.png" alt="作品" class="l-main__works--img">
                        </a>
                        <h3 class="l-main__works--name">ゴリラクリニック<span> 様</span></h3>
                        <h4 class="l-main__works--role">担当業務</h4>
                        <p class="l-main__works--roleDescription">コーディング / jQueryプログラミング / WordPress機能改修 / サイトリリース</p>
                        <p class="l-main__works--description">LPサイトの改修を担当しました。
                            jQueryにてクライアント様のご用件に沿った動きを表現しました。また、表示崩れが生じているページのプログラムを読み取り、修正しました。
                        </p>
                    </div>
                    <div class="l-main__works--item">
                        <a href="#"><img src="<?php echo get_template_directory_uri(); ?>/src/img/portfolioImg.png" alt="作品" class="l-main__works--img"></a>
                        <h3 class="l-main__works--name">安重 一弥 ポートフォリオサイト<span> 様</span></h3>
                        <h4 class="l-main__works--role">担当業務</h4>
                        <p class="l-main__works--roleDescription">デザイン / コーディング / jQueryプログラミング / WordPress実装 / サイトリリース</p>
                        <p class="l-main__works--description">実績をメインに伝えるサイトとして、シンプルで伝わりやすい構成で制作しました。
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <section class="l-main__contact" id="contact">
            <h2 class="l-main__contact--title c-section">Contact</h2>
            <div class="l-main__contact--wrapper">
                <p class="l-main__contact--text">お問い合わせは、以下のフォームよりお送りください。</p>
                <form action="#" class="l-main__form" method="post" novalidate>
                    <div class="c-formWrap">
                      <label for="name">お名前 <span class="c-need">【必須】</span></label>
                      <input id="name" class="c-formArea" name="name" type="text" placeholder="お名前を入力してください">
                    </div>
                    <div class="c-formWrap">
                      <label for="email">メールアドレス <span class="c-need">【必須】</span></label>
                      <input id="email" class="c-formArea" name="email" type="email" placeholder="メールアドレスを入力してください">
                    </div>
                    <div class="c-formWrap">
                      <label for="message">お問い合わせ内容 <span class="c-need">【必須】</span></label>
                      <textarea id="message" class="c-formArea c-textArea" name="message"></textarea>
                    </div>
                    <div class="c-actions">
                      <button class="c-btn" type="submit">Submit</button>
                    </div>
                  </form>
            </div>
        </section>
    </main>
    <footer class="l-footer">
        <div class="l-footer__wrapper">
            <p class="l-footer__text">Anju Kazuya</p>
            <p class="l-footer__copyRight">© 2024 Anju Kazuya</p>
        </div>
    </footer>
    <?php wp_footer(); ?>
</body>
</html>