<?php
defined('ABSPATH') || exit;

// Ambil data dari WordPress
$events      = labnesia_get_events(3);
$experts     = labnesia_get_experts(6);
$partners    = labnesia_get_partners();
$testimonials = labnesia_get_testimonials(1);
$services    = labnesia_get_services(3);

get_header();
?>

<?php get_template_part('template-parts/hero'); ?>
<?php get_template_part('template-parts/stats'); ?>
<?php get_template_part('template-parts/services', null, ['services' => $services]); ?>
<?php get_template_part('template-parts/why-us'); ?>
<?php get_template_part('template-parts/events', null, ['events' => $events]); ?>
<?php get_template_part('template-parts/experts', null, ['experts' => $experts]); ?>
<?php get_template_part('template-parts/testimonials', null, ['testimonials' => $testimonials]); ?>
<?php get_template_part('template-parts/partners', null, ['partners' => $partners]); ?>
<?php get_template_part('template-parts/cta'); ?>

<?php get_footer(); ?>
