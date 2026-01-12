{extends file='layout.tpl'}

{block name=content}
    <main class="container"> 
        {foreach $categories as $id => $category}
            <section class="category-section">           
                <div class="category">
                    <h2 class="category-title">{$category.name}</h2>
                    <a href="/category?id={$id}">View all</a>
                </div>
                <div class="news-grid">
                    {foreach $category.articles as $article}
                        <article class="card">
                            <div class="card-content">
                                <img class="card-img" src="{$article.img_url}">
                                <h3 class="card-title">{$article.article_name}</h3>                       
                                <span class="card-tag">{$article.published_at|date_format:"%B %e %Y"}</span>
                                <p class="card-text">
                                    {$article.article_description|truncate:100:"..."}
                                </p>                         
                                <a href="/article?id={$article.id}" class="card-link">
                                    Read
                                </a>
                            </div>
                        </article>
                    {/foreach}
                </div>        
            </section>
        {/foreach}
    </main>
{/block}