{extends file="layout.tpl"}

{block name=content}
    <div class="container">
        {if $category}
            <div class="category-header">
                <h1 class="category-page-title">{$category.name}</h1>
                <p class="category-description">{$category.description}</p>
            </div>

            <div class="sort">
                <span class="count-badge">Total: {$total}</span>
                <div>
                    <span>by views</span>
                    <a href="/category?{http_build_query(array_merge($smarty.get, ['views' => "ASC"]))}">ascending</a>
                    <a href="/category?{http_build_query(array_merge($smarty.get, ['views' => "DESC"]))}">descending</a>         
                </div>

                <div>
                    <span>by date</span>
                    <a href="/category?{http_build_query(array_merge($smarty.get, ['created' => "ASC"]))}">ascending</a>
                    <a href="/category?{http_build_query(array_merge($smarty.get, ['created' => "DESC"]))}">descending</a>         
                </div>
            </div>
            <div class="articles-vertical-list">
                {foreach $articles as $article}
                    <article class="article-row-card">
                        <div class="row-image">
                            <img src="{$article.img_url}" alt="{$article.name}">
                        </div>
                        <div class="row-content">
                            <p class="article-date"><span >{$article.created_at|date_format:"%B %e, %Y"}</span>  views: {$article.views}</p>       
                            <h4 href="/article/{$article.id}">{$article.name}</h4>                   
                            <p class="row-text">{$article.description|truncate:200:"..."}</p>
                            <a href="/article?id={$article.id}" class="read-more">Read</a>
                        </div>
                    </article>
                {/foreach}
                <div class="pager">
                    {if $prev_url}
                        <a href="{$prev_url}">Previous</a>
                    {/if}
                    {if $next_url}
                        <a href="{$next_url}">Next</a>
                    {/if}
                </div>
            </div>
        {else}
            <h1>There is no categoty.</h2>
        {/if} 
    </div>
{/block}