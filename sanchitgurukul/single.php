<?php get_header(); ?>

<style>
/* --- minimal styling (move to style.css later) --- */
.layout { display:grid; grid-template-columns:240px 1fr 300px; gap:1.25rem; align-items:start; }
.widget-item { background:#fafafa; padding:.75rem; margin-bottom:1rem; border-radius:8px; box-shadow:0 1px 2px rgba(0,0,0,.05); }
.category-tree ul { list-style:none; margin:0; padding-left:.75rem; }
.category-tree li { margin:.25rem 0; position:relative; padding-left:.5rem; }
.category-tree li:before { content:''; position:absolute; left:0; top:.9rem; width:.5rem; height:1px; background:#ccc; }
.category-tree ul ul { padding-left:.9rem; border-left:2px dashed rgba(0,0,0,.05); margin-left:.5rem; }
.meta { color:#666; font-size:.9rem; margin-bottom:.5rem; }
.article-title { margin:.25rem 0 .5rem; }
.post-list li { display:flex; align-items:center; gap:.5rem; margin-bottom:.6rem; }
.post-list img { width:48px; height:48px; object-fit:cover; border-radius:6px; flex:0 0 48px; }
.separator { height:1px; background:linear-gradient(90deg,transparent,#ddd,transparent); margin:.8rem 0; }
</style>

<main class="container">
  <div class="layout">

    <!-- LEFT SIDEBAR -->
    <aside class="left">
      <!-- TIME TO REACH -->
      <div class="widget-item">
        <strong>Time to Read</strong>
        <?php
          $text = wp_strip_all_tags( get_post_field('post_content', get_the_ID()) );
          $words = str_word_count( $text );
          $wpm   = 200;
          $mins  = max(1, ceil($words / $wpm));
          echo '<p style="margin:.3rem 0 0">'.esc_html($mins).' minute'.($mins>1?'s':'').' read</p>';
        ?>
      </div>

      <!-- CATEGORY TREE -->
      <div class="widget-item category-tree">
        <strong>Categories</strong>
        <?php
          $cats = get_categories(['hide_empty'=>0,'orderby'=>'name']);
          if ($cats) {
            foreach ($cats as $c) $children_by_parent[$c->parent][]=$c;
            function render_cat_tree($parent,&$children_by_parent){
              if(empty($children_by_parent[$parent])) return;
              echo '<ul>';
              foreach($children_by_parent[$parent] as $cat){
                echo '<li><a href="'.esc_url(get_category_link($cat->term_id)).'">'.esc_html($cat->name).'</a>';
                render_cat_tree($cat->term_id,$children_by_parent);
                echo '</li>';
              }
              echo '</ul>';
            }
            render_cat_tree(0,$children_by_parent);
          } else {
            echo '<p>No categories yet.</p>';
          }
        ?>
      </div>
    </aside>

    <!-- MAIN ARTICLE -->
    <section class="main">
      <?php if(have_posts()): while(have_posts()): the_post(); ?>
        <article>
          <h2 class="article-title"><?php the_title(); ?></h2>
          <div class="meta">
            By <?php the_author(); ?> • <?php the_time('F j, Y'); ?> • 
            <?php the_category(', '); ?> • 
            <?php echo esc_html($mins); ?> min read
          </div>
          <div class="content"><?php the_content(); ?></div>
        </article>
      <?php endwhile; endif; ?>
    </section>

    <!-- RIGHT SIDEBAR -->
    <aside class="right">

      <!-- 4 Recent Articles -->
      <div class="widget-item">
        <strong>Recent Articles</strong>
        <ul class="post-list">
          <?php
            $recent = wp_get_recent_posts(['numberposts'=>4,'post_status'=>'publish']);
            foreach($recent as $r){
              $pid = $r['ID'];
              $thumb = get_the_post_thumbnail($pid,'thumbnail',['alt'=>'']);
              $title = esc_html($r['post_title']);
              $link  = get_permalink($pid);
              echo '<li><a href="'.esc_url($link).'">';
              echo $thumb ? $thumb : '<img src="'.esc_url(get_template_directory_uri().'/assets/img/default-thumb.png').'" alt="">';
              echo '<span>'.$title.'</span></a></li>';
            }
          ?>
        </ul>
      </div>

      <div class="separator"></div>

      <!-- 5 Top Articles -->
      <div class="widget-item">
        <strong>Top Articles</strong>
        <ul class="post-list">
          <?php
            $top = get_posts(['posts_per_page'=>5,'orderby'=>'comment_count','order'=>'DESC']);
            if($top){
              foreach($top as $p){
                $pid = $p->ID;
                $thumb = get_the_post_thumbnail($pid,'thumbnail',['alt'=>'']);
                $title = esc_html(get_the_title($pid));
                $link  = get_permalink($pid);
                echo '<li><a href="'.esc_url($link).'">';
                echo $thumb ? $thumb : '<img src="'.esc_url(get_template_directory_uri().'/assets/img/default-thumb.png').'" alt="">';
                echo '<span>'.$title.'</span></a></li>';
              }
            }
          ?>
        </ul>
      </div>
    </aside>

  </div>
</main>

<?php get_footer(); ?>
