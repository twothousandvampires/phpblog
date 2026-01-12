{extends file="layout.tpl"}

{block name=content}
    <div class="container article-page-layout">
        {if $article}
            <section class="main-article">
                <article class="full-post">
                    <div class="post-header">
                        <span class="card-tag">{$article.name}</span>
                        <h1 class="post-title">{$article.description}</h1>
                        <div class="post-meta">
                            <time>{$article.created_at|date_format:"%B %e, %Y"}</time>
                        </div>
                    </div>
                    <div class="post-main-image">
                        <img src="{$article.img_url}" alt="{$article.name}">
                    </div>   
                    <div class="post-text">
                        {$article.text}
                    </div>
                </article>
            </section>
            <aside class="sidebar">
                <div class="sidebar-list">
                    {foreach $same_articles as $item}
                        <a href="/article?id={$item.id}" class="sidebar-card">
                            <div class="sidebar-card-img">
                                <img src="{$item.img_url}" alt="{$item.description}">
                            </div>
                            <div class="sidebar-card-info">
                                <h4>{$item.text|truncate:50:"..."}</h4>
                                <time>{$item.created_at|date_format:"%b %e"}</time>
                            </div>
                        </a>
                    {/foreach}
                </div>
            </aside>
        {else}
            <h1>There is no article.<h1>
        {/if}
    </div>
{/block}
