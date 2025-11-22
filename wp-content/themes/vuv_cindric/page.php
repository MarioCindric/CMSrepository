<?php
get_header();
?>
<main>
<?php
if ( have_posts() )
{
while ( have_posts() )
{
the_post();
echo "<h2>".$post->post_title."</h2>";
echo "<div>".$post->post_content."</div>";
}
}
?>
</main>
<?php
get_footer();
?>