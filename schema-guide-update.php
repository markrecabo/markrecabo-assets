<?php
/**
 * Update Cluster Post 3: Schema Markup Guide with JSON templates
 * This REPLACES post ID 430 with an improved version
 */

$db_host = 'wp_db';
$db_user = 'root';
$db_pass = 'nyki0t8cuzznvlbpitkehxcvnm7tvcri';
$db_name = 'wordpress';

$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($mysqli->connect_error) die('DB connection failed: ' . $mysqli->connect_error);
$mysqli->set_charset('utf8mb4');

$post_id = 430;

// Delete old post
$mysqli->query("DELETE FROM wp_posts WHERE ID = $post_id");
$mysqli->query("DELETE FROM wp_postmeta WHERE post_id = $post_id");
echo "Deleted old post $post_id\n";

$post_date = date('Y-m-d H:i:s');
$post_date_gmt = gmdate('Y-m-d H:i:s');
$slug = 'how-to-add-schema-markup-to-squarespace';

$title = 'How to Add Schema Markup to Squarespace: Complete Guide with JSON Templates (2026)';
$excerpt = 'Step-by-step guide to adding schema markup on Squarespace. Includes copy-paste JSON-LD templates for Organization, Article, FAQ, and Breadcrumb schema. Know exactly where to paste each one.';

$content = '<p>Squarespace provides basic structured data, but it is not enough if you want rich results in Google or visibility in AI search. This guide gives you the exact JSON-LD code to add, tells you which pages need it, and shows you exactly where to paste it in Squarespace.</p>

<p>Every template below is ready to copy-paste. Replace the placeholder values with your own information.</p>

<h2>Where to Add Schema Code in Squarespace</h2>

<p>Squarespace has two places to inject code, and the distinction matters:</p>

<h3>Global Code Injection (Site-Wide)</h3>

<p>Go to <strong>Settings → Advanced → Code Injection → Header</strong>. Code placed here appears on <strong>every page</strong> of your site. Use this for:</p>

<ul>
<li><strong>Organization schema</strong> (same on every page)</li>
<li><strong>WebSite schema</strong> (same on every page)</li>
<li><strong>Social profile links</strong> (same everywhere)</li>
</ul>

<h3>Per-Page Code Injection</h3>

<p>Open any page in the editor, click the <strong>gear icon (Page Settings) → Advanced → Page Header Code Injection</strong>. Code placed here appears <strong>only on that specific page</strong>. Use this for:</p>

<ul>
<li><strong>Article schema</strong> (only on blog posts or articles)</li>
<li><strong>FAQ schema</strong> (only on pages with FAQ content)</li>
<li><strong>Service schema</strong> (only on service/landing pages)</li>
<li><strong>Product schema</strong> (only on product pages)</li>
</ul>

<p><strong>Important limitation:</strong> Squarespace does not offer per-post header code injection for blog posts. Blog posts can only use global Code Injection. This means Article schema must be added globally with dynamic detection (a plugin handles this) or you accept that it will reference the same data on every blog post.</p>

<p>For static pages (About, Services, Contact, landing pages), per-page injection works perfectly and is the recommended approach.</p>

<h2>Organization Schema (Global)</h2>

<p>Add this to <strong>Settings → Advanced → Code Injection → Header</strong>. Replace all placeholder values.</p>

<pre>{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Your Business Name",
  "url": "https://yourdomain.com",
  "logo": "https://yourdomain.com/images/logo.png",
  "description": "Brief description of what your business does",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "123 Main Street",
    "addressLocality": "City",
    "addressRegion": "State",
    "postalCode": "12345",
    "addressCountry": "US"
  },
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+1-555-555-5555",
    "contactType": "customer service",
    "email": "hello@yourdomain.com"
  },
  "sameAs": [
    "https://www.linkedin.com/in/yourprofile/",
    "https://twitter.com/yourhandle",
    "https://www.facebook.com/yourpage",
    "https://github.com/yourusername"
  ]
}</pre>

<p>What each field does:</p>
<ul>
<li><strong>name:</strong> Your registered business name</li>
<li><strong>url:</strong> Your homepage URL</li>
<li><strong>logo:</strong> Direct link to your logo image (at least 112x112px)</li>
<li><strong>address:</strong> Physical business address (omit if online-only)</li>
<li><strong>contactPoint:</strong> Phone and contact email</li>
<li><strong>sameAs:</strong> Links to your social profiles (helps Google connect your brand)</li>
</ul>

<h2>WebSite Schema (Global)</h2>

<p>Add this alongside your Organization schema in the global Header injection. This enables sitelinks searchbox in Google.</p>

<pre>{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "Your Business Name",
  "url": "https://yourdomain.com",
  "potentialAction": {
    "@type": "SearchAction",
    "target": {
      "@type": "EntryPoint",
      "urlTemplate": "https://yourdomain.com/search?q={search_term_string}"
    },
    "query-input": "required name=search_term_string"
  }
}</pre>

<p>Note: The search URL template may need adjustment depending on your Squarespace search page URL structure. For most Squarespace sites, <code>/search?q={search_term_string}</code> works.</p>

<h2>Article Schema (Per-Page for Static Pages)</h2>

<p>For blog posts, Squarespace already adds basic Article schema. But for landing pages or custom article-style pages, add this via <strong>page-specific</strong> Code Injection (gear icon → Advanced → Page Header Code Injection):</p>

<pre>{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "Your Article Title Here",
  "description": "A 2-3 sentence summary of the article content",
  "author": {
    "@type": "Person",
    "name": "Mark Recabo",
    "url": "https://yourdomain.com/about/"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Your Business Name",
    "logo": {
      "@type": "ImageObject",
      "url": "https://yourdomain.com/images/logo.png",
      "width": 200,
      "height": 60
    }
  },
  "datePublished": "2026-06-12",
  "dateModified": "2026-06-12",
  "image": {
    "@type": "ImageObject",
    "url": "https://yourdomain.com/images/article-featured.jpg",
    "width": 1200,
    "height": 630
  },
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "https://yourdomain.com/this-page-url/"
  }
}</pre>

<p>Replace the date fields with your actual publish and modification dates in <code>YYYY-MM-DD</code> format. Update <code>dateModified</code> whenever you make significant edits.</p>

<p><strong>For blog posts:</strong> Since per-post code injection is not available, your options are: (1) add Article schema globally and accept it applies to all pages, or (2) use a <a href="https://markrecabo.com/downloads/dynamic-schema-generator-for-squarespace/">schema plugin</a> that dynamically generates correct Article schema per blog post.</p>

<h2>FAQ Schema (Per-Page)</h2>

<p>Add this via per-page Code Injection on any page that has FAQ content. Replace the example questions and answers with your own. Add or remove question/answer pairs as needed.</p>

<pre>{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What is Squarespace?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Squarespace is a website builder and hosting platform that allows users to create professional websites without coding. It includes templates, e-commerce tools, and built-in SEO features."
      }
    },
    {
      "@type": "Question",
      "name": "Do I need to add schema markup manually on Squarespace?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Squarespace adds basic schema automatically, but it is limited. Adding comprehensive schema markup manually or with a plugin helps your pages appear as rich results in Google and improves AI search visibility."
      }
    },
    {
      "@type": "Question",
      "name": "Where do I paste schema code in Squarespace?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "For site-wide schema like Organization, use Settings → Advanced → Code Injection → Header. For page-specific schema like FAQ or Article, open the page editor, click the gear icon → Advanced → Page Header Code Injection."
      }
    },
    {
      "@type": "Question",
      "name": "Can I add schema to individual blog posts?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Squarespace does not support per-post header code injection. For blog post schema, you need to use global Code Injection with dynamic detection or a schema plugin that handles this automatically."
      }
    }
  ]
}</pre>

<p><strong>Rules for FAQ schema:</strong></p>
<ul>
<li>Each question must be a real question your visitors ask</li>
<li>Answers should be 2-4 sentences (600 characters max)</li>
<li>Include at least 2 questions, but 4-8 is the sweet spot</li>
<li>FAQ content must be visible on the page (do not hide it)</li>
<li>Do not add FAQ schema to pages that do not actually contain FAQs</li>
</ul>

<h2>BreadcrumbList Schema (Per-Page)</h2>

<p>Helps Google understand your page hierarchy. Add via per-page Code Injection.</p>

<pre>{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "https://yourdomain.com/"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Services",
      "item": "https://yourdomain.com/services/"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "name": "This Page Title",
      "item": "https://yourdomain.com/this-page-url/"
    }
  ]
}</pre>

<p>Adjust the breadcrumb trail to match your actual site structure. Include every level from homepage down to the current page.</p>

<h2>Service Schema (Per-Page for Service Pages)</h2>

<p>For service or landing pages, add this via per-page Code Injection.</p>

<pre>{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": "Service Name",
  "description": "Detailed description of what this service includes",
  "provider": {
    "@type": "Organization",
    "name": "Your Business Name",
    "url": "https://yourdomain.com"
  },
  "areaServed": {
    "@type": "Country",
    "name": "Worldwide"
  },
  "url": "https://yourdomain.com/services/this-service/",
  "image": "https://yourdomain.com/images/service-image.jpg"
}</pre>

<h2>Quick Reference: Which Schema Goes Where</h2>

<table style="width:100%; border-collapse: collapse;">
<tr style="border-bottom: 1px solid #333;">
<th style="text-align:left; padding: 8px 0;">Schema Type</th>
<th style="text-align:left; padding: 8px 0;">Location</th>
<th style="text-align:left; padding: 8px 0;">Injection Method</th>
</tr>
<tr style="border-bottom: 1px solid #222;">
<td style="padding: 8px 0;">Organization</td>
<td style="padding: 8px 0;">Every page</td>
<td style="padding: 8px 0;">Global Code Injection</td>
</tr>
<tr style="border-bottom: 1px solid #222;">
<td style="padding: 8px 0;">WebSite</td>
<td style="padding: 8px 0;">Every page</td>
<td style="padding: 8px 0;">Global Code Injection</td>
</tr>
<tr style="border-bottom: 1px solid #222;">
<td style="padding: 8px 0;">Article</td>
<td style="padding: 8px 0;">Blog posts, articles</td>
<td style="padding: 8px 0;">Global (limitation) or plugin</td>
</tr>
<tr style="border-bottom: 1px solid #222;">
<td style="padding: 8px 0;">FAQPage</td>
<td style="padding: 8px 0;">Pages with FAQs</td>
<td style="padding: 8px 0;">Per-page Code Injection</td>
</tr>
<tr style="border-bottom: 1px solid #222;">
<td style="padding: 8px 0;">BreadcrumbList</td>
<td style="padding: 8px 0;">All pages</td>
<td style="padding: 8px 0;">Per-page Code Injection</td>
</tr>
<tr style="border-bottom: 1px solid #222;">
<td style="padding: 8px 0;">Service</td>
<td style="padding: 8px 0;">Service pages</td>
<td style="padding: 8px 0;">Per-page Code Injection</td>
</tr>
<tr style="border-bottom: 1px solid #222;">
<td style="padding: 8px 0;">Product</td>
<td style="padding: 8px 0;">Product/download pages</td>
<td style="padding: 8px 0;">Per-page Code Injection</td>
</tr>
</table>

<h2>How to Validate Your Schema</h2>

<p>Always validate after adding schema code:</p>

<ol>
<li><a href="https://validator.schema.org/" target="_blank" rel="noopener">Schema.org Validator</strong></a> -- Enter your URL. Check for errors (red) and warnings (yellow). Fix errors immediately.</li>
<li><a href="https://search.google.com/test/rich-results" target="_blank" rel="noopener">Google Rich Results Test</strong></a> -- Enter your URL. This shows which rich results you are eligible for. Not all schema types produce visible rich results, but they still help search engines understand your content.</li>
<li><strong>Wait 1-2 weeks</strong> then check Google Search Console → Performance. Rich results often take time to appear.</li>
</ol>

<h2>Common Mistakes to Avoid</h2>

<p><strong>Adding FAQ schema without visible FAQ content.</strong> Google can penalize structured data that does not match visible page content. If you add FAQ schema, the FAQ section must be visible on the page (not hidden behind tabs or accordions that require interaction to reveal).</p>

<p><strong>Syntax errors in JSON-LD.</strong> One missing comma or bracket breaks the entire block. Always validate at Schema.org before saving. Use <a href="https://jsonlint.com/" target="_blank" rel="noopener">JSONLint</a> to check syntax.</p>

<p><strong>Adding the same schema type twice.</strong> If Squarespace already adds Article schema to blog posts, do not add another Article schema block globally. Duplicate schema types confuse Google. Use a plugin that intelligently merges or replaces existing schema.</p>

<p><strong>Forgetting to update dateModified.</strong> When you edit a page, update the <code>dateModified</code> field in your schema. Stale dates signal neglect to search engines.</p>

<p><strong>Adding schema types that do not match the page.</strong> Do not add Product schema to a blog post. Do not add LocalBusiness schema if you do not have a physical address. Mismatched schema can be ignored or penalized.</p>

<h2>Manual vs Plugin: Which Approach?</h2>

<p><strong>Manual approach works if:</strong> You have a simple site with 5-10 pages. You only need Organization + WebWebsite schema globally. You do not mind that blog posts get generic Article schema.</p>

<p><strong>A plugin is better if:</strong> You want correct Article schema on every blog post (with the right headline, date, and author for each post). You want BreadcrumbList schema generated automatically. You want to avoid maintaining JSON code across dozens of pages. You want a validator built in.</p>

<p>A <a href="https://markrecabo.com/downloads/dynamic-schema-generator-for-squarespace/">Squarespace schema generator plugin</a> handles all of this automatically. It detects page types, generates correct schema per page, and includes a browser console validator. Install once, structure everything.</p>

<p><em>Related: <a href="https://markrecabo.com/squarespace-seo-checklist-2026/">Squarespace SEO Checklist</a> | <a href="https://markrecabo.com/squarespace-meta-titles-descriptions/">Meta Titles & Descriptions Guide</a></em></p>';

// Insert the updated post
$content_esc = $mysqli->real_escape_string($content);
$title_esc = $mysqli->real_escape_string($title);
$excerpt_esc = $mysqli->real_escape_string($excerpt);

$sql = "INSERT INTO wp_posts (post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_name, post_type, post_content_filtered, to_ping, pinged, post_modified, post_modified_gmt, guid)
        VALUES (1, '$post_date', '$post_date_gmt', '$content_esc', '$title_esc', '$excerpt_esc', 'publish', 'closed', 'closed', '$slug', 'post', '', '', '', '$post_date', '$post_date_gmt', 'https://markrecabo.com/?p=0')";

$date = $post_date;

if (!$mysqli->query($sql)) { die("ERROR: " . $mysqli->error); }
$new_id = $mysqli->insert_id;
$mysqli->query("UPDATE wp_posts SET guid = 'https://markrecabo.com/?p=$new_id' WHERE ID = $new_id");

$yoast = array(
    '_yoast_wpseo_title' => 'How to Add Schema Markup to Squarespace: Guide + JSON Templates 2026',
    '_yoast_wpseo_metadesc' => 'Step-by-step guide with copy-paste JSON-LD templates for Organization, Article, FAQ, and Breadcrumb schema on Squarespace. Know exactly where to paste each one.',
    '_yoast_wpseo_opengraph-title' => 'How to Add Schema Markup to Squarespace | JSON Templates 2026',
    '_yoast_wpseo_opengraph-description' => 'Complete guide to adding schema markup on Squarespace with ready-to-use JSON templates. Organization, Article, FAQ, Breadcrumb schema explained with exact injection locations.',
    '_yoast_wpseo_schema-page-type' => 'ItemPage',
    '_yoast_wpseo_schema-article-type' => 'Article',
);
foreach ($yoast as $k => $v) {
    $v_esc = $mysqli->real_escape_string($v);
    $mysqli->query("INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES ($new_id, '$k', '$v_esc')");
}

// Category
$cat = $mysqli->query("SELECT term_id FROM wp_terms WHERE slug = 'squarespace' LIMIT 1");
$cat_id = $cat->fetch_assoc()['term_id'];
$mysqli->query("UPDATE wp_term_taxonomy SET count = count + 1 WHERE term_id = $cat_id AND taxonomy = 'category'");
$tt_id = $mysqli->query("SELECT term_taxonomy_id FROM wp_term_taxonomy WHERE term_id = $cat_id AND taxonomy = 'category' LIMIT 1")->fetch_assoc()['term_taxonomy_id'];
$mysqli->query("INSERT INTO wp_term_relationships (object_id, term_taxonomy_id) VALUES ($new_id, $tt_id)");

echo "CREATED updated schema guide: Post ID $new_id\n";
$mysqli->close();
