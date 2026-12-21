<?php get_header(); ?>



    <main>
        <div class="hero">
            <h1><img src="images/Logo.png" alt="ポートフォリオヒーロー画像"></h1>
        </div>

        <div class="mainContents innerWrap">
            <div class="works">
                <h2 class="heading">pickup works</h2>
                <div class="worksDetail">
                    <a href="worksDetail.html">
                        <img class="thumbnail01"
                        src="images/スクリーンショット 2026-12-01 200554.png" alt="ポートフォリオサムネイル1">
                    </a>
                    <!-- <img class="thumbnail02"
                    src="images/Dammy Works 2.png" alt="ポートフォリオサムネイル2"> -->
                    <!-- <img class="thumbnail03"
                    src="images/Dammy Works 1.png" alt="ポートフォリオサムネイル3"> -->
                    <!-- <img class="thumbnail04"
                    src="images/Dammy Works 3.png" alt="ポートフォリオサムネイル4"> -->
                    
                </div>
                
                <a href="worksDetail.html">
                        <p class="detailLink">この作品について</p>
                    </a>

                <a href="works.html" ><p class="mainButton">more works</p></a>
            </div>

            <div class="mainRight">
                <div class="profile">
                    <h2 class="heading">profile</h2>
                    <figure><img src="images/69.png" alt="プロフィール画像">
                        <figcaption>Web制作を勉強中です。</figcaption>
                    </figure>
                    <a href="profile.html" ><p class="mainButton">about me</p></a>
                </div>
                <div class="contact">
                    <h2 class="heading">contact...</h2>
                    <a href="contact.html"><p class="accentButton">ご連絡はこちらから</p></a>
                </div>
            </div>
        </div>

        <div class="snsArea">
            <h2 class="snsHeading">sns</h2>
            <a href="#">
                <p>GitHub</p>
            </a>
        </div>

    </main>
   

    <?php get_footer(); ?>