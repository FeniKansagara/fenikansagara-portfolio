<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Live Client Work | Feni Kansagara</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

<style>
:root {
    --black: #171717;
    --dark-grey: #303030;
    --grey: #777777;
    --off-white: #f8f8f8;
    --white: #ffffff;
    --border: #dedede;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: var(--off-white);
    color: var(--dark-grey);
    line-height: 1.7;
}

.container {
    width: 88%;
    max-width: 1200px;
    margin: auto;
}

header {
    background: white;
    border-bottom: 1px solid var(--border);
    padding: 25px 0;
}

header h1 {
    color: var(--black);
    font-family: 'Playfair Display', serif;
    font-size: 32px;
}

header p {
    color: var(--grey);
    font-size: 13px;
}

.back-btn {
    position: fixed;
    top: 18px;
    right: 22px;
    z-index: 1000;
    background: var(--black);
    color: white;
    padding: 10px 19px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
}

.back-btn:hover {
    background: #444;
}

main {
    padding: 55px 0 75px;
}

.section {
    margin-bottom: 58px;
}

.section-heading {
    margin-bottom: 23px;
}

.section-heading span {
    display: block;
    color: var(--grey);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 3px;
    margin-bottom: 7px;
}

.section-heading h2 {
    color: var(--black);
    font-family: 'Playfair Display', serif;
    font-size: 30px;
}

.section-heading p {
    color: var(--grey);
    font-size: 13px;
    margin-top: 5px;
}

.gallery {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
}

.work-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 9px;
    padding: 14px;
    overflow: hidden;
    transition: .3s;
}

.work-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(0,0,0,.07);
}

.media-frame {
    width: 100%;
    aspect-ratio: 1080 / 1350;
    background: #eee;
    border-radius: 5px;
    overflow: hidden;
}

.media-frame img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
}

.work-card h3 {
    color: var(--black);
    font-size: 15px;
    margin: 13px 2px 3px;
}

.work-card p {
    color: var(--grey);
    font-size: 12px;
}

.tag {
    display: inline-block;
    background: #eee;
    color: #444;
    border-radius: 4px;
    padding: 4px 9px;
    font-size: 10px;
    font-weight: 700;
    margin: 8px 2px 2px;
}

/* REELS */

.reel-frame {
    width: 100%;
    aspect-ratio: 9 / 16;
    background: #111;
    border-radius: 5px;
    overflow: hidden;
}

.reel-frame video {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

/* SCREENSHOTS */

.screenshot-frame {
    width: 100%;
    min-height: 220px;
    background: #eee;
    border-radius: 5px;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

.screenshot-frame img {
    width: 100%;
    height: auto;
    max-height: 620px;
    object-fit: contain;
}

/* BLOG */

.blog-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 9px;
    padding: 25px;
    height: auto;
}

.blog-card h3 {
    color: var(--black);
    font-family: 'Playfair Display', serif;
    font-size: 21px;
    margin-bottom: 9px;
}

.blog-card p {
    color: var(--grey);
    font-size: 13px;
    margin-bottom: 12px;
}

/* FOOTER */

footer {
    background: var(--black);
    text-align: center;
    padding: 22px 10px;
}

footer p {
    color: #ccc;
    font-size: 12px;
}

footer strong {
    color: white;
}

/* RESPONSIVE */

@media (max-width: 900px) {
    .gallery {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .container {
        width: 92%;
    }

    .gallery {
        grid-template-columns: 1fr;
    }

    main {
        padding-top: 35px;
    }

    .back-btn {
        top: 14px;
        right: 12px;
        padding: 9px 13px;
    }
}
</style>
</head>

<body>

<a href="index.html#projects" class="back-btn">← Back</a>

<header>
    <div class="container">
        <h1>Live Client Work</h1>
        <p>Practical digital marketing work, content and campaign screenshots.</p>
    </div>
</header>

<main class="container">

    <!-- SINGLE POST -->

    <section class="section">

        <div class="section-heading">
            <span>01 / SOCIAL MEDIA</span>
            <h2>Single Post</h2>
            <p>Single social media creative.</p>
        </div>

        <div class="gallery">

            <article class="work-card">
                <div class="media-frame">
                    <img src="images/live-work/single-post1.png" alt="Single Post">
                </div>

                <h3>Single Post 01</h3>
                <span class="tag">Single Post</span>
            </article>

        </div>

    </section>

    <!-- CAROUSEL POSTS -->

    <section class="section">

        <div class="section-heading">
            <span>02 / SOCIAL MEDIA</span>
            <h2>Carousel Posts</h2>
            <p>Three carousel post creatives.</p>
        </div>

        <div class="gallery">

            <article class="work-card">
                <div class="media-frame">
                    <img src="images/live-work/carousel-post1.png" alt="Carousel 1">
                </div>
                <h3>Carousel Post 01</h3>
                <span class="tag">Carousel</span>
            </article>

            <article class="work-card">
                <div class="media-frame">
                    <img src="images/live-work/carousel-post2.png" alt="Carousel 2">
                </div>
                <h3>Carousel Post 02</h3>
                <span class="tag">Carousel</span>
            </article>

            <article class="work-card">
                <div class="media-frame">
                    <img src="images/live-work/carousel-post3.png" alt="Carousel 3">
                </div>
                <h3>Carousel Post 03</h3>
                <span class="tag">Carousel</span>
            </article>

        </div>

    </section>

    <!-- REELS -->

    <section class="section">

        <div class="section-heading">
            <span>03 / VIDEO CONTENT</span>
            <h2>Reels</h2>
            <p>Two short-form video projects.</p>
        </div>

        <div class="gallery">

            <article class="work-card">
                <div class="reel-frame">
                    <video controls preload="metadata">
                        <source src="videos/Reel1.mp4" type="video/mp4">
                    </video>
                </div>
                <h3>Reel 01</h3>
                <span class="tag">Reel</span>
            </article>

            <article class="work-card">
                <div class="reel-frame">
                    <video controls preload="metadata">
                        <source src="videos/Reel2.mp4" type="video/mp4">
                    </video>
                </div>
                <h3>Reel 02</h3>
                <span class="tag">Reel</span>
            </article>

        </div>

    </section>

    <!-- SEO AUDIT -->

    <section class="section">

        <div class="section-heading">
            <span>04 / WEBSITE ANALYSIS</span>
            <h2>SEO Audit</h2>
            <p>Website SEO audit screenshot.</p>
        </div>

        <div class="gallery">

            <article class="work-card">
                <div class="screenshot-frame">
                    <img src="images/live-work/seo-audit1.png" alt="SEO Audit">
                </div>
                <h3>SEO Audit 01</h3>
                <span class="tag">SEO</span>
            </article>

        </div>

    </section>

    <!-- GOOGLE ADS -->

    <section class="section">

        <div class="section-heading">
            <span>05 / PAID ADVERTISING</span>
            <h2>Google Ads</h2>
            <p>Two Google Ads campaign screenshots.</p>
        </div>

        <div class="gallery">

            <article class="work-card">
                <div class="screenshot-frame">
                    <img src="images/live-work/google-ads1.png" alt="Google Ads 1">
                </div>
                <h3>Google Ads Screenshot 01</h3>
                <span class="tag">Google Ads</span>
            </article>

            <article class="work-card">
                <div class="screenshot-frame">
                    <img src="images/live-work/google-ads2.png" alt="Google Ads 2">
                </div>
                <h3>Google Ads Screenshot 02</h3>
                <span class="tag">Google Ads</span>
            </article>

        </div>

    </section>

    <!-- META ADS -->

    <section class="section">

        <div class="section-heading">
            <span>06 / PAID ADVERTISING</span>
            <h2>Meta Ads</h2>
            <p>Two Meta Ads campaign screenshots.</p>
        </div>

        <div class="gallery">

            <article class="work-card">
                <div class="screenshot-frame">
                    <img src="images/live-work/meta-ads1.png" alt="Meta Ads 1">
                </div>
                <h3>Meta Ads Screenshot 01</h3>
                <span class="tag">Meta Ads</span>
            </article>

            <article class="work-card">
                <div class="screenshot-frame">
                    <img src="images/live-work/meta-ads2.png" alt="Meta Ads 2">
                </div>
                <h3>Meta Ads Screenshot 02</h3>
                <span class="tag">Meta Ads</span>
            </article>

        </div>

    </section>

    <!-- BLOG -->

    <section class="section">

        <div class="section-heading">
            <span>07 / CONTENT WRITING</span>
            <h2>Blog & Content Writing</h2>
            <p>Blog content displayed in a natural-height layout.</p>
        </div>

        <article class="blog-card">

            <h3>Blog Writing Project</h3>

            <p>
                This section is reserved for your blog content.
                Add your blog title, introduction, content and
                relevant details here. The blog card uses natural
                height, so it expands according to the amount of text
                instead of being forced into the 1080 × 1350 post size.
            </p>

            <span class="tag">Blog Writing</span>

        </article>

    </section>

</main>

<footer>
    <p>&copy; 2026 <strong>Feni Kansagara</strong>. Live Client Work Portfolio.</p>
    <p>Learn • Create • Grow</p>
</footer>

</body>
</html>