<?php declare(strict_types=1);require_once __DIR__.'/include/db_connect.php';require_once __DIR__.'/include/Parsedown.php';function create_meta_description(string $text,int $maxLength=155):string{$cleanText=trim($text);if(mb_strlen($cleanText)<=$maxLength){return $cleanText;}$trimmedText=mb_substr($cleanText,0,$maxLength);$lastSpace=mb_strrpos($trimmedText,' ');if($lastSpace!==false){$trimmedText=mb_substr($trimmedText,0,$lastSpace);}return $trimmedText.'...';}function handle_error(string $message,?\Throwable $exception=null):void{if($exception&&defined('ENVIRONMENT')&&ENVIRONMENT==='development'){error_log($message." | Exception: ".$exception->getMessage());die("Error: ".$message."<br>".$exception->getMessage());}else{if($exception){error_log($message." | Exception: ".$exception->getMessage());}header("HTTP/1.0 404 Not Found");if(file_exists(__DIR__.'/include/404_template.php')){include __DIR__.'/include/404_template.php';}else{die("Sorry, the page you are looking for could not be found.");}exit;}}if(!isset($_GET['id'])||!filter_var($_GET['id'],FILTER_VALIDATE_INT)||$_GET['id']<=0){handle_error("Invalid or missing article ID.");}$article_id=(int)$_GET['id'];try{$stmt=$pdo->prepare("\n        SELECT \n            c.course_name as title, \n            c.course_description as content, \n            c.author,\n            c.published_date, \n            c.updated_at, -- Added this field\n            c.video_url, \n            c.references_text,\n            cat.category_name, \n            cat.category_image\n        FROM course c\n        LEFT JOIN categories cat ON c.category_id = cat.category_id\n        WHERE c.course_id = :id\n    ");$stmt->execute([':id'=>$article_id]);$article=$stmt->fetch(PDO::FETCH_ASSOC);if(!$article){handle_error("Article with ID {$article_id} not found in the database.");}}catch(PDOException $e){handle_error("A database error occurred while fetching the article.",$e);}$Parsedown=new Parsedown();$Parsedown->setSafeMode(true);$page_title=htmlspecialchars($article['title'])." | Adept Insights";$plain_text_content=strip_tags($Parsedown->text($article['content']));$page_meta_description=htmlspecialchars(create_meta_description($plain_text_content));$canonical_url="https://www.adepteliteconsulting.com/adept_article.php?id=".$article_id;$main_image_url="https://www.adepteliteconsulting.com".($article['category_image']?? '/images/blog/default.jpg');$main_image_path=parse_url($main_image_url,PHP_URL_PATH);$video_embed_url='';if(!empty($article['video_url'])&&preg_match('/^https:\/\/www\.youtube\.com\/embed\/[a-zA-Z0-9_-]+$/',$article['video_url'])){$video_embed_url=$article['video_url'];} ?><!doctypehtml><html lang="en"><head><script src="https://www.googletagmanager.com/gtag/js?id=G-35WTVBEQG2"async></script><script>function gtag(){dataLayer.push(arguments)}window.dataLayer=window.dataLayer||[],gtag("js",new Date),gtag("config","G-35WTVBEQG2")</script><meta charset="UTF-8"><meta content="width=device-width,initial-scale=1"name="viewport"><title><?=$page_title?></title><meta content="<?=$page_meta_description?>"name="description"><link href="<?=$canonical_url?>"rel="canonical"><meta content="#0056b3"name="theme-color"><link href="<?=htmlspecialchars($main_image_path)?>"rel="preload"as="image"><meta content="<?=$page_title?>"property="og:title"><meta content="<?=$page_meta_description?>"property="og:description"><meta content="<?=htmlspecialchars($main_image_url)?>"property="og:image"><meta content="<?=$canonical_url?>"property="og:url"><meta content="article"property="og:type"><meta content="Adept Training Center"property="og:site_name"><meta content="<?=!empty($article['published_date'])?date('c',strtotime($article['published_date'])):''?>"property="article:published_time"><meta content="<?=!empty($article['author'])?htmlspecialchars($article['author']):'Adept Training Center'?>"property="article:author"><meta content="summary_large_image"name="twitter:card"><meta content="<?=$page_title?>"name="twitter:title"><meta content="<?=$page_meta_description?>"name="twitter:description"><meta content="<?=htmlspecialchars($main_image_url)?>"name="twitter:image"><link href="/favicon.ico"rel="icon"sizes="any"><link href="/images/favicons/favicon.svg"rel="icon"type="image/svg+xml"><link href="/images/favicons/apple-touch-icon.png"rel="apple-touch-icon"><link href="/css/header.css"rel="stylesheet"><link href="/css/article-page.css"rel="stylesheet"><script src="https://kit.fontawesome.com/27ae433552.js"async crossorigin="anonymous"></script></head><body><?php require_once __DIR__.'/include/header1.php'; ?><div class="adt-breadcrumb"><div class="adt-header__container"><nav aria-label="breadcrumb"><ol class="adt-breadcrumb__list"><li class="adt-breadcrumb__item"><a href="/">Home</a></li><li class="adt-breadcrumb__item"><a href="/adept_blog.php">Blog</a></li><li class="adt-breadcrumb__item active"aria-current="page"><?=htmlspecialchars($article['title'])?></li></ol></nav></div></div><main class="article-page"><article class="article-container"><header class="article-header"><div class="article-header__image"><img alt="<?=htmlspecialchars($article['title'])?>"fetchpriority="high"height="630"src="<?=htmlspecialchars($main_image_path)?>"width="1200"></div><div class="article-header__content"><?php if(!empty($article['category_name'])): ?><span class="article-category"><?=htmlspecialchars($article['category_name'])?></span><?php endif; ?><h1 class="article-title"><?=htmlspecialchars($article['title'])?></h1><?php if(!empty($article['published_date'])): ?><p class="article-meta">Published on<?=date('F j, Y',strtotime($article['published_date']))?></p><?php endif; ?></div></header><?php if($video_embed_url): ?><div class="article-video"><iframe allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"allowfullscreen frameborder="0"loading="lazy"src="<?=htmlspecialchars($video_embed_url)?>"title="Embedded YouTube video for the article:<?=htmlspecialchars($article['title'])?>"></iframe></div><?php endif; ?><div class="article-body"><?=$Parsedown->text($article['content'])?></div><footer class="article-footer"><?php if(!empty($article['author'])): ?><div class="author-signature"><p>Written by,</p><p class="author-name"><?=htmlspecialchars($article['author'])?></p></div><?php endif; ?><?php if(!empty($article['references_text'])): ?><div class="references"><h3>References</h3><p><em><?=nl2br(htmlspecialchars($article['references_text']))?></em></p></div><?php endif; ?></footer></article><section class="join-us-section"><div class="join-us-container"><h2>Stay Ahead of the Curve</h2><p>Join our community and get the latest articles and course updates delivered to your inbox.</p><form class="newsletter-form"id="article-newsletter-form"><input name="email"placeholder="Enter your email address"required type="email"> <button type="submit">Subscribe</button><div class="form-message"></div></form></div></section></main><?php require_once __DIR__.'/include/footer.php'; ?><script src="/javascript/header.js"defer></script><script src="/javascript/newsletter.js"defer></script><script type="application/ld+json">{
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "Article",
          "mainEntityOfPage": {
            "@type": "WebPage",
            "@id": "<?=$canonical_url?>"
          },
          "headline": "<?=htmlspecialchars($article['title'])?>",
          "image": "<?=htmlspecialchars($main_image_url)?>",
          "datePublished": "<?=!empty($article['published_date'])?date('c',strtotime($article['published_date'])):''?>",<?php if(!empty($article['updated_at'])): ?>"dateModified": "<?=date('c',strtotime($article['updated_at']))?>",<?php endif; ?>"author": {
            "@type": "Person",
            "name": "<?=!empty($article['author'])?htmlspecialchars($article['author']):'Adept Training Center'?>"
          },
          "publisher": {
            "@type": "Organization",
            "name": "Adept Training Center",
            "logo": {
              "@type": "ImageObject",
              "url": "https://www.adepteliteconsulting.com/images/Adept_Training_Center_Logo.png"
            }
          },
          "description": "<?=$page_meta_description?>"
        },
        {
          "@type": "BreadcrumbList",
          "itemListElement": [{
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "https://www.adepteliteconsulting.com/"
          },{
            "@type": "ListItem",
            "position": 2,
            "name": "Blog",
            "item": "https://www.adepteliteconsulting.com/adept_blog.php"
          },{
            "@type": "ListItem",
            "position": 3,
            "name": "<?=htmlspecialchars($article['title'])?>",
            "item": "<?=$canonical_url?>"
          }]
        }
      ]
    }</script></body></html>