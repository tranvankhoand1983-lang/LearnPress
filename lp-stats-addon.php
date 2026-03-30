<?php
/**
 * Plugin Name: LearnPress Stats Dashboard
 * Description: Hiển thị thống kê tổng số khóa học, học viên và khóa học hoàn thành.
 * Version: 1.0
 * Author: Cấn Đức Điệp (Thay tên bạn vào đây)
 */

if (!defined('ABSPATH')) exit;

// Hàm truy vấn dữ liệu từ LearnPress
function get_lp_total_stats() {
    global $wpdb;

    // 1. Tổng số khóa học hiện có
    $total_courses = wp_count_posts('lp_course')->publish;

    // 2. Tổng số học viên đã đăng ký (Đếm user_id duy nhất trong bảng learnpress_user_items)
    $total_students = $wpdb->get_var("SELECT COUNT(DISTINCT user_id) FROM {$wpdb->prefix}learnpress_user_items");

    // 3. Số lượng khóa học đã được hoàn thành (Status: completed)
    $completed_courses = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}learnpress_user_items WHERE status = 'completed' AND item_type = 'lp_course'");

    return [
        'courses' => $total_courses ? $total_courses : 0,
        'students' => $total_students ? $total_students : 0,
        'completed' => $completed_courses ? $completed_courses : 0
    ];
}

// TẠO DASHBOARD WIDGET CHO ADMIN
add_action('wp_dashboard_setup', 'lp_stats_dashboard_widget');
function lp_stats_dashboard_widget() {
    wp_add_dashboard_widget('lp_stats_id', 'LearnPress Stats - Admin Dashboard', 'lp_stats_widget_content');
}

function lp_stats_widget_content() {
    $stats = get_lp_total_stats();
    echo '<p>📚 <b>Tổng số khóa học:</b> ' . $stats['courses'] . '</p>';
    echo '<p>👨‍🎓 <b>Tổng số học viên:</b> ' . $stats['students'] . '</p>';
    echo '<p>🏆 <b>Khóa học hoàn thành:</b> ' . $stats['completed'] . '</p>';
}

// TẠO SHORTCODE [lp_total_stats] CHO FRONTEND
add_shortcode('lp_total_stats', 'lp_stats_shortcode_display');
function lp_stats_shortcode_display() {
    $stats = get_lp_total_stats();
    $output = '<div style="border: 2px solid #0073aa; padding: 20px; border-radius: 10px; background: #f1f1f1;">';
    $output .= '<h3>📊 THỐNG KÊ HỆ THỐNG</h3>';
    $output .= '<ul>';
    $output .= '<li>Tổng khóa học: ' . $stats['courses'] . '</li>';
    $output .= '<li>Tổng học viên: ' . $stats['students'] . '</li>';
    $output .= '<li>Khóa học hoàn thành: ' . $stats['completed'] . '</li>';
    $output .= '</ul>';
    $output .= '</div>';
    return $output;
}