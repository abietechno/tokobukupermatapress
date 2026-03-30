<?php
/**
 * Plugin Name: PermataPress REST API Extensions
 * Description: Exposes WooCommerce product data (price, author, etc.) in the WordPress REST API for the Nuxt frontend.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Disable WooCommerce Blocks in Gutenberg editor to fix
 * "Cannot read properties of undefined (reading 'mark')" error
 * caused by old WooCommerce (5.x) on WordPress 6.9+
 */
add_action('enqueue_block_editor_assets', function () {
    wp_deregister_script('wc-blocks-vendors');
    wp_deregister_script('wc-blocks');
    wp_deregister_script('wc-blocks-registry');
    wp_deregister_script('wc-blocks-data');
}, 100);

add_action('rest_api_init', function () {
    // Register 'product_price' field
    register_rest_field('product', 'product_price', [
        'get_callback' => function ($post) {
            $price = get_post_meta($post['id'], '_regular_price', true);
            return $price ? floatval($price) : 0;
        },
        'schema' => [
            'type' => 'number',
            'description' => 'Product regular price',
        ],
    ]);

    // Register 'product_sale_price' field
    register_rest_field('product', 'product_sale_price', [
        'get_callback' => function ($post) {
            $sale = get_post_meta($post['id'], '_sale_price', true);
            return $sale ? floatval($sale) : 0;
        },
        'schema' => [
            'type' => 'number',
            'description' => 'Product sale price',
        ],
    ]);

    // Register 'product_discount' field (percentage)
    register_rest_field('product', 'product_discount', [
        'get_callback' => function ($post) {
            $regular = floatval(get_post_meta($post['id'], '_regular_price', true));
            $sale = floatval(get_post_meta($post['id'], '_sale_price', true));
            if ($regular > 0 && $sale > 0 && $sale < $regular) {
                return round((($regular - $sale) / $regular) * 100);
            }
            return 0;
        },
        'schema' => [
            'type' => 'number',
            'description' => 'Discount percentage',
        ],
    ]);

    // Register 'book_author' field - try custom field first, then product attribute
    register_rest_field('product', 'book_author', [
        'get_callback' => function ($post) {
            // Check custom meta field
            $author = get_post_meta($post['id'], '_author', true);
            if (!empty($author)) return $author;

            $author = get_post_meta($post['id'], 'author', true);
            if (!empty($author)) return $author;

            $author = get_post_meta($post['id'], 'book_author', true);
            if (!empty($author)) return $author;

            // Check WooCommerce product attributes
            if (function_exists('wc_get_product')) {
                $product = wc_get_product($post['id']);
                if ($product) {
                    $attrs = $product->get_attributes();
                    foreach ($attrs as $key => $attr) {
                        $lower_key = strtolower($key);
                        if (in_array($lower_key, ['pa_author', 'pa_penulis', 'author', 'penulis'])) {
                            if (is_object($attr) && method_exists($attr, 'get_options')) {
                                $options = $attr->get_options();
                                if (!empty($options)) {
                                    // For taxonomy attributes
                                    $terms = [];
                                    foreach ($options as $term_id) {
                                        $term = get_term($term_id);
                                        if ($term && !is_wp_error($term)) {
                                            $terms[] = $term->name;
                                        }
                                    }
                                    if (!empty($terms)) return implode(', ', $terms);
                                }
                            }
                        }
                    }
                }
            }

            return '';
        },
        'schema' => [
            'type' => 'string',
            'description' => 'Book author name',
        ],
    ]);

    // Register 'product_sku' field
    register_rest_field('product', 'product_sku', [
        'get_callback' => function ($post) {
            return get_post_meta($post['id'], '_sku', true) ?: '';
        },
        'schema' => [
            'type' => 'string',
            'description' => 'Product SKU',
        ],
    ]);

    // Register 'stock_status' field
    register_rest_field('product', 'stock_status', [
        'get_callback' => function ($post) {
            return get_post_meta($post['id'], '_stock_status', true) ?: 'instock';
        },
        'schema' => [
            'type' => 'string',
            'description' => 'Stock status',
        ],
    ]);

    // Register 'product_categories' field - full category info
    register_rest_field('product', 'product_categories', [
        'get_callback' => function ($post) {
            $terms = get_the_terms($post['id'], 'product_cat');
            if (!$terms || is_wp_error($terms)) return [];
            return array_values(array_map(function ($term) {
                return [
                    'id'   => $term->term_id,
                    'name' => $term->name,
                    'slug' => $term->slug,
                ];
            }, $terms));
        },
        'schema' => [
            'type' => 'array',
            'description' => 'Product categories',
        ],
    ]);

    // Register 'product_tags' field - full tag info
    register_rest_field('product', 'product_tags', [
        'get_callback' => function ($post) {
            $terms = get_the_terms($post['id'], 'product_tag');
            if (!$terms || is_wp_error($terms)) return [];
            return array_values(array_map(function ($term) {
                return [
                    'id'   => $term->term_id,
                    'name' => $term->name,
                    'slug' => $term->slug,
                ];
            }, $terms));
        },
        'schema' => [
            'type' => 'array',
            'description' => 'Product tags',
        ],
    ]);

    // Register 'product_attributes' field - WooCommerce attributes  
    register_rest_field('product', 'product_attributes', [
        'get_callback' => function ($post) {
            if (!function_exists('wc_get_product')) return [];
            $product = wc_get_product($post['id']);
            if (!$product) return [];

            $result = [];
            $attrs = $product->get_attributes();
            foreach ($attrs as $key => $attr) {
                $label = $key;
                $values = [];

                if (is_object($attr) && method_exists($attr, 'is_taxonomy') && $attr->is_taxonomy()) {
                    // Taxonomy-based attribute (e.g. pa_penulis)
                    $taxonomy = $attr->get_taxonomy_object();
                    $label = $taxonomy ? $taxonomy->attribute_label : wc_attribute_label($key);
                    $terms = $attr->get_terms();
                    if ($terms) {
                        foreach ($terms as $term) {
                            $values[] = $term->name;
                        }
                    }
                } elseif (is_object($attr) && method_exists($attr, 'get_options')) {
                    // Custom attribute
                    $label = method_exists($attr, 'get_name') ? $attr->get_name() : $key;
                    $values = $attr->get_options();
                }

                if (!empty($values)) {
                    $result[] = [
                        'name'   => $label,
                        'values' => $values,
                    ];
                }
            }
            return $result;
        },
        'schema' => [
            'type' => 'array',
            'description' => 'Product attributes',
        ],
    ]);
});

/**
 * Hide "Visit Site" and "Visit Store" links from WP Admin
 * since wp-backend is used as a headless CMS only.
 */

// Remove "Visit Site" from the admin bar (top bar)
add_action('admin_bar_menu', function ($wp_admin_bar) {
    $wp_admin_bar->remove_node('site-name');   // "Visit Site" dropdown in admin bar
    $wp_admin_bar->remove_node('view-site');    // "Visit Site" link
    $wp_admin_bar->remove_node('view-store');   // "Visit Store" link (WooCommerce)
}, 999);

// Remove "Visit Store" from WooCommerce admin menu
add_action('admin_menu', function () {
    // Remove the "Visit Store" submenu under WooCommerce
    remove_submenu_page('woocommerce', 'https://localhost/permatapress/wp-backend/shop/');
}, 999);

// Also hide via CSS as a fallback for any remaining "Visit" links
add_action('admin_head', function () {
    echo '<style>
        #wp-admin-bar-site-name,
        #wp-admin-bar-view-site,
        #wp-admin-bar-view-store,
        .wp-submenu a[href*="shop/"] { display: none !important; }
    </style>';
});

/**
 * ==============================================
 * CONTACT SETTINGS - Admin Page & REST API
 * ==============================================
 */

// Register settings
add_action('admin_init', function () {
    $fields = [
        'pp_contact_address'   => 'Alamat',
        'pp_contact_phone'     => 'No. Telepon',
        'pp_contact_email'     => 'Email',
        'pp_contact_whatsapp'  => 'No. WhatsApp',
        'pp_contact_maps_embed' => 'Google Maps Embed URL',
        'pp_contact_hours'     => 'Jam Operasional',
    ];

    foreach ($fields as $key => $label) {
        register_setting('pp_contact_settings', $key, ['sanitize_callback' => 'sanitize_textarea_field']);
    }
});

// Add admin menu page
add_action('admin_menu', function () {
    add_options_page(
        'Pengaturan Kontak',
        'Pengaturan Kontak',
        'manage_options',
        'pp-contact-settings',
        'pp_contact_settings_page'
    );
}, 20);

function pp_contact_settings_page() {
    if (!current_user_can('manage_options')) return;
    
    // Handle form submission
    if (isset($_POST['pp_contact_nonce']) && wp_verify_nonce($_POST['pp_contact_nonce'], 'pp_contact_save')) {
        $fields = ['pp_contact_address', 'pp_contact_phone', 'pp_contact_email', 'pp_contact_whatsapp', 'pp_contact_maps_embed', 'pp_contact_hours'];
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                update_option($field, sanitize_textarea_field($_POST[$field]));
            }
        }
        echo '<div class="notice notice-success"><p>Pengaturan kontak berhasil disimpan!</p></div>';
    }
    
    // Get current values with defaults
    $address  = get_option('pp_contact_address', 'Jl. Simo Rukun 5/9-AA, Sukomanunggal - Surabaya');
    $phone    = get_option('pp_contact_phone', '0813 3095 3978');
    $email    = get_option('pp_contact_email', 'info@permatapress.co.id');
    $whatsapp = get_option('pp_contact_whatsapp', '6281330953978');
    $maps     = get_option('pp_contact_maps_embed', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.85!2d112.71!3d-7.26!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fdc445a5e5f7%3A0x0!2sJl.+Simo+Rukun%2C+Sukomanunggal%2C+Surabaya!5e0!3m2!1sid!2sid');
    $hours    = get_option('pp_contact_hours', "Senin - Jumat: 08:00 - 17:00\nSabtu: 08:00 - 12:00\nMinggu & Hari Libur: Tutup");
    ?>
    <div class="wrap">
        <h1>Pengaturan Kontak PermataPress</h1>
        <p>Pengaturan ini akan ditampilkan di halaman <strong>Contact</strong> dan footer website.</p>
        <form method="post" action="">
            <?php wp_nonce_field('pp_contact_save', 'pp_contact_nonce'); ?>
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="pp_contact_address">Alamat</label></th>
                    <td><textarea name="pp_contact_address" id="pp_contact_address" rows="3" class="large-text"><?php echo esc_textarea($address); ?></textarea></td>
                </tr>
                <tr>
                    <th scope="row"><label for="pp_contact_phone">No. Telepon</label></th>
                    <td><input type="text" name="pp_contact_phone" id="pp_contact_phone" value="<?php echo esc_attr($phone); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="pp_contact_email">Email</label></th>
                    <td><input type="email" name="pp_contact_email" id="pp_contact_email" value="<?php echo esc_attr($email); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="pp_contact_whatsapp">No. WhatsApp</label></th>
                    <td>
                        <input type="text" name="pp_contact_whatsapp" id="pp_contact_whatsapp" value="<?php echo esc_attr($whatsapp); ?>" class="regular-text" />
                        <p class="description">Format internasional tanpa +, contoh: 6281330953978</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="pp_contact_maps_embed">Google Maps Embed URL</label></th>
                    <td>
                        <input type="url" name="pp_contact_maps_embed" id="pp_contact_maps_embed" value="<?php echo esc_attr($maps); ?>" class="large-text" />
                        <p class="description">Buka Google Maps → Klik "Share" → "Embed a map" → Salin URL dari src="..."</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="pp_contact_hours">Jam Operasional</label></th>
                    <td><textarea name="pp_contact_hours" id="pp_contact_hours" rows="4" class="large-text"><?php echo esc_textarea($hours); ?></textarea></td>
                </tr>
            </table>
            <?php submit_button('Simpan Pengaturan'); ?>
        </form>
    </div>
    <?php
}

// REST API endpoint for contact settings (public, no auth needed)
add_action('rest_api_init', function () {
    register_rest_route('permatapress/v1', '/contact', [
        'methods'  => 'GET',
        'callback' => function () {
            return [
                'address'    => get_option('pp_contact_address', 'Jl. Simo Rukun 5/9-AA, Sukomanunggal - Surabaya'),
                'phone'      => get_option('pp_contact_phone', '0813 3095 3978'),
                'email'      => get_option('pp_contact_email', 'info@permatapress.co.id'),
                'whatsapp'   => get_option('pp_contact_whatsapp', '6281330953978'),
                'maps_embed' => get_option('pp_contact_maps_embed', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.85!2d112.71!3d-7.26!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fdc445a5e5f7%3A0x0!2sJl.+Simo+Rukun%2C+Sukomanunggal%2C+Surabaya!5e0!3m2!1sid!2sid'),
                'hours'      => get_option('pp_contact_hours', "Senin - Jumat: 08:00 - 17:00\nSabtu: 08:00 - 12:00\nMinggu & Hari Libur: Tutup"),
            ];
        },
        'permission_callback' => '__return_true',
    ]);

    // Navigation pages endpoint - returns published pages as tree for frontend nav
    register_rest_route('permatapress/v1', '/nav-pages', [
        'methods'  => 'GET',
        'callback' => function () {
            // System pages to exclude from navigation
            $exclude_slugs = ['home', 'cart', 'checkout', 'shop', 'my-account', 'katalog'];

            $pages = get_posts([
                'post_type'      => 'page',
                'post_status'    => 'publish',
                'posts_per_page' => 50,
                'orderby'        => 'menu_order title',
                'order'          => 'ASC',
            ]);

            // Build flat list first, excluding system pages
            $all = [];
            $exclude_ids = [];
            foreach ($pages as $page) {
                if (in_array($page->post_name, $exclude_slugs, true)) {
                    $exclude_ids[] = $page->ID;
                    continue;
                }
                $all[] = [
                    'id'         => $page->ID,
                    'title'      => get_the_title($page->ID),
                    'slug'       => $page->post_name,
                    'parent'     => $page->post_parent,
                    'menu_order' => $page->menu_order,
                    'children'   => [],
                ];
            }

            // Build tree: attach children to their parent
            $indexed = [];
            foreach ($all as &$item) {
                $indexed[$item['id']] = &$item;
            }
            unset($item);

            $tree = [];
            foreach ($indexed as &$item) {
                $pid = $item['parent'];
                // If parent is a system/excluded page or 0, treat as top-level
                if ($pid === 0 || in_array($pid, $exclude_ids, true) || !isset($indexed[$pid])) {
                    $tree[] = &$item;
                } else {
                    $indexed[$pid]['children'][] = &$item;
                }
            }
            unset($item);

            return $tree;
        },
        'permission_callback' => '__return_true',
    ]);

    // Homepage settings endpoint
    register_rest_route('permatapress/v1', '/homepage', [
        'methods'  => 'GET',
        'callback' => function () {
            $features = [];
            for ($i = 1; $i <= 4; $i++) {
                $features[] = [
                    'icon'  => get_option("pp_home_feature_{$i}_icon", ''),
                    'title' => get_option("pp_home_feature_{$i}_title", ''),
                    'desc'  => get_option("pp_home_feature_{$i}_desc", ''),
                ];
            }
            return [
                'tagline'     => get_option('pp_home_tagline', 'Penerbit & Distributor Buku Terpercaya'),
                'description' => get_option('pp_home_description', 'Permata Press merupakan perusahaan yang bergerak dibidang Penerbitan dan pendistribusian buku. Buku itu meliputi buku Anak-anak, Sekolah, Perguruan tinggi dan Umum.'),
                'features'    => $features,
            ];
        },
        'permission_callback' => '__return_true',
    ]);
});

/**
 * ==============================================
 * HOMEPAGE SETTINGS - Admin Page
 * ==============================================
 */
add_action('admin_menu', function () {
    add_options_page(
        'Pengaturan Homepage',
        'Pengaturan Homepage',
        'manage_options',
        'pp-homepage-settings',
        'pp_homepage_settings_page'
    );
}, 21);

function pp_homepage_settings_page() {
    if (!current_user_can('manage_options')) return;

    $default_features = [
        ['icon' => 'local_shipping', 'title' => 'Pengiriman Buku', 'desc' => 'Pengiriman cepat ke seluruh Indonesia'],
        ['icon' => 'shopping_cart', 'title' => 'Pembelian Grosir', 'desc' => 'Harga spesial untuk pembelian grosir'],
        ['icon' => 'support_agent', 'title' => 'Layanan Pelanggan', 'desc' => 'Siap membantu setiap pertanyaan Anda'],
        ['icon' => 'payments', 'title' => 'Pembayaran Fleksibel', 'desc' => 'Tunai, transfer, dan metode lainnya'],
    ];

    if (isset($_POST['pp_home_nonce']) && wp_verify_nonce($_POST['pp_home_nonce'], 'pp_home_save')) {
        update_option('pp_home_tagline', sanitize_textarea_field($_POST['pp_home_tagline'] ?? ''));
        update_option('pp_home_description', sanitize_textarea_field($_POST['pp_home_description'] ?? ''));
        for ($i = 1; $i <= 4; $i++) {
            update_option("pp_home_feature_{$i}_icon", sanitize_text_field($_POST["pp_home_feature_{$i}_icon"] ?? ''));
            update_option("pp_home_feature_{$i}_title", sanitize_text_field($_POST["pp_home_feature_{$i}_title"] ?? ''));
            update_option("pp_home_feature_{$i}_desc", sanitize_text_field($_POST["pp_home_feature_{$i}_desc"] ?? ''));
        }
        echo '<div class="notice notice-success"><p>Pengaturan homepage berhasil disimpan!</p></div>';
    }

    $tagline = get_option('pp_home_tagline', 'Penerbit & Distributor Buku Terpercaya');
    $desc    = get_option('pp_home_description', 'Permata Press merupakan perusahaan yang bergerak dibidang Penerbitan dan pendistribusian buku. Buku itu meliputi buku Anak-anak, Sekolah, Perguruan tinggi dan Umum.');
    ?>
    <div class="wrap">
        <h1>Pengaturan Homepage PermataPress</h1>
        <form method="post" action="">
            <?php wp_nonce_field('pp_home_save', 'pp_home_nonce'); ?>
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="pp_home_tagline">Tagline</label></th>
                    <td><input type="text" name="pp_home_tagline" id="pp_home_tagline" value="<?php echo esc_attr($tagline); ?>" class="large-text" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="pp_home_description">Deskripsi Perusahaan</label></th>
                    <td><textarea name="pp_home_description" id="pp_home_description" rows="4" class="large-text"><?php echo esc_textarea($desc); ?></textarea></td>
                </tr>
            </table>

            <h2>Fitur Unggulan (4 Icon)</h2>
            <p class="description">Icon menggunakan <a href="https://fonts.google.com/icons" target="_blank">Google Material Symbols</a>. Contoh: local_shipping, shopping_cart, support_agent, payments</p>
            <table class="form-table">
                <?php for ($i = 1; $i <= 4; $i++):
                    $f_icon  = get_option("pp_home_feature_{$i}_icon", $default_features[$i-1]['icon']);
                    $f_title = get_option("pp_home_feature_{$i}_title", $default_features[$i-1]['title']);
                    $f_desc  = get_option("pp_home_feature_{$i}_desc", $default_features[$i-1]['desc']);
                ?>
                <tr>
                    <th scope="row">Fitur <?php echo $i; ?></th>
                    <td>
                        <p><label>Icon: <input type="text" name="pp_home_feature_<?php echo $i; ?>_icon" value="<?php echo esc_attr($f_icon); ?>" class="regular-text" /></label></p>
                        <p><label>Judul: <input type="text" name="pp_home_feature_<?php echo $i; ?>_title" value="<?php echo esc_attr($f_title); ?>" class="regular-text" /></label></p>
                        <p><label>Deskripsi: <input type="text" name="pp_home_feature_<?php echo $i; ?>_desc" value="<?php echo esc_attr($f_desc); ?>" class="large-text" /></label></p>
                    </td>
                </tr>
                <?php endfor; ?>
            </table>
            <?php submit_button('Simpan Pengaturan'); ?>
        </form>
    </div>
    <?php
}
