<?php
/**
 * Plugin Name: Network Site Stats
 * Description: Hiển thị thống kê danh sách các trang web con dành cho Super Admin.
 * Version: 1.0
 * Author: Dung
 */

if (!defined('ABSPATH')) {
    exit;
}

// 1. Tạo menu trong trang Network Admin Dashboard
function nss_add_network_menu() {
    add_menu_page(
        'Network Stats',             // Tiêu đề trang
        'Network Stats',             // Tên menu hiển thị
        'manage_network',            // Quyền hạn (chỉ Super Admin mới thấy)
        'network-site-stats',        // Slug của trang
        'nss_render_stats_page',     // Hàm hiển thị nội dung
        'dashicons-chart-bar',       // Icon biểu đồ
        30                           // Vị trí menu
    );
}
// Lưu ý: Phải dùng hook network_admin_menu thay vì admin_menu thông thường
add_action('network_admin_menu', 'nss_add_network_menu');

// 2. Hàm hiển thị nội dung trang thống kê
function nss_render_stats_page() {
    // Lấy danh sách tất cả các trang web con
    $sites = get_sites();

    echo '<div class="wrap">';
    echo '<h1>Thống kê các trang web trong mạng lưới</h1>';
    echo '<table class="wp-list-table widefat fixed striped">';
    echo '<thead>
            <tr>
                <th>ID</th>
                <th>Tên Site (Blog Name)</th>
                <th>Số lượng bài viết</th>
                <th>Ngày đăng bài mới nhất</th>
                <th>Đường dẫn</th>
            </tr>
          </thead>';
    echo '<tbody>';

    foreach ($sites as $site) {
        $blog_id = $site->blog_id;

        // Chuyển sang ngữ cảnh của site con để lấy dữ liệu
        switch_to_blog($blog_id);

        $blog_details = get_blog_details($blog_id);
        
        // Lấy số lượng bài viết đã xuất bản
        $post_counts = wp_count_posts();
        $total_posts = $post_counts->publish;

        // Lấy bài viết mới nhất
        $recent_posts = wp_get_recent_posts(array(
            'numberposts' => 1,
            'post_status' => 'publish'
        ));
        
        $last_post_date = !empty($recent_posts) ? $recent_posts[0]['post_date'] : 'Chưa có bài viết';

        echo '<tr>';
        echo '<td>' . $blog_id . '</td>';
        echo '<td>' . esc_html($blog_details->blogname) . '</td>';
        echo '<td>' . $total_posts . ' bài</td>';
        echo '<td>' . $last_post_date . '</td>';
        echo '<td><a href="' . esc_url(get_home_url()) . '" target="_blank">Xem trang</a></td>';
        echo '</tr>';

        // Trả lại ngữ cảnh trang web ban đầu (Rất quan trọng)
        restore_current_blog();
    }

    echo '</tbody></table></div>';
}