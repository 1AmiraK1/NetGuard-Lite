<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function netguard_render_tabs( $config, $active ) {
    echo '<h2 class="nav-tab-wrapper">';
    foreach ( $config as $tab_key => $tab ) {
        $class = ( $active === $tab_key ) ? 'nav-tab nav-tab-active' : 'nav-tab';
        echo '<a href="#" class="' . esc_attr( $class ) . '">' . esc_html( $tab['title'] ) . '</a>';
    }
    echo '</h2>';
}

function netguard_render_tab_content( $config, $active_tab ) {
    
    if ( empty( $config[ $active_tab ]['sections'] ) ) return;

    foreach ( $config[ $active_tab ]['sections'] as $section ) {
        
        echo '<h2 style="margin-top:30px;">' . esc_html( $section['title'] ) . '</h2>';
        
        foreach ( $section['items'] as $field ) {
            $key = $field['key'];
            $type = $field['type'];
            $label = $field['label'];
            $desc = isset( $field['desc'] ) ? $field['desc'] : '';
            $saved = get_option( $key, isset($field['default']) ? $field['default'] : '' );

            if ( $type === 'url_list' ) {
                if ( ! empty($saved) && is_array($saved) && ! isset($saved[0]['url']) ) {
                     $new_saved = [];
                     foreach($saved as $old_url) {
                         if(is_string($old_url)) $new_saved[] = ['url' => $old_url, 'active' => true];
                     }
                     $saved = $new_saved;
                }
                if (!is_array($saved)) $saved = [];

                ?>
                <div class="netguard-url-manager" style="background:#fff; border:1px solid #ccd0d4; padding:20px; max-width:800px;">
                    <h3><?php echo esc_html($label); ?></h3>
                    <?php if($desc) echo '<p class="description" style="margin-bottom:15px;">' . wp_kses_post($desc) . '</p>'; ?>
                    
                    <div style="display:flex; gap:10px; margin-bottom:15px; align-items:center;">
                        <input type="text" id="netguard_new_url_input" class="regular-text" placeholder="example.com or *.google.com" style="flex:1;">
                        <button type="button" id="netguard_add_url_btn" class="button button-secondary"><?php _e('Add Rule', 'netguard'); ?></button>
                    </div>

                    <table class="widefat striped">
                        <thead>
                            <tr>
                                <th style="width: 50px; text-align:center;"><?php _e('Active', 'netguard'); ?></th>
                                <th><?php _e('Pattern / Host', 'netguard'); ?></th>
                                <th style="width: 80px; text-align:center;"><?php _e('Action', 'netguard'); ?></th>
                            </tr>
                        </thead>
                        <tbody id="netguard_url_list_body">
                            <?php foreach ( $saved as $index => $item ) : 
                                $url = esc_attr( $item['url'] );
                                $active = !isset($item['active']) || $item['active']; 
                            ?>
                                <tr>
                                    <td style="text-align:center; vertical-align:middle;">
                                        <input type="checkbox" name="<?php echo $key; ?>[<?php echo $index; ?>][active]" value="1" <?php checked($active, true); ?>>
                                    </td>
                                    <td style="vertical-align:middle;">
                                        <input type="text" name="<?php echo $key; ?>[<?php echo $index; ?>][url]" value="<?php echo $url; ?>" class="regular-text" style="width:100%;">
                                    </td>
                                    <td style="text-align:center; vertical-align:middle;">
                                        <button type="button" class="button button-link-delete netguard-remove-row" style="color:#b32d2e;">Delete</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <script>
                    jQuery(document).ready(function($) {
                        var listBody = $('#netguard_url_list_body');
                        
                        $('#netguard_add_url_btn').click(function(e) {
                            e.preventDefault();
                            var input = $('#netguard_new_url_input');
                            var val = input.val().trim();
                            if (val === '') { alert('Enter a URL'); return; }
                            
                            var newIndex = listBody.children('tr').length + 1000 + Math.floor(Math.random() * 1000);
                            
                            var row = '<tr>' +
                                '<td style="text-align:center; vertical-align:middle;">' +
                                    '<input type="checkbox" name="<?php echo $key; ?>['+newIndex+'][active]" value="1" checked>' +
                                '</td>' +
                                '<td style="vertical-align:middle;">' +
                                    '<input type="text" name="<?php echo $key; ?>['+newIndex+'][url]" value="' + val.replace(/"/g, '&quot;') + '" class="regular-text" style="width:100%;">' +
                                '</td>' +
                                '<td style="text-align:center; vertical-align:middle;">' +
                                    '<button type="button" class="button button-link-delete netguard-remove-row" style="color:#b32d2e;">Delete</button>' +
                                '</td>' +
                            '</tr>';
                            
                            listBody.append(row);
                            input.val('');
                        });

                        listBody.on('click', '.netguard-remove-row', function() {
                            $(this).closest('tr').remove();
                        });
                    });
                    </script>
                </div>
                <?php
            } elseif ( $type === 'select' ) {
                echo '<table class="form-table"><tr><th scope="row">' . esc_html($label) . '</th><td>';
                echo '<select name="' . esc_attr( $key ) . '">';
                foreach ( $field['options'] as $opt_val => $opt_label ) {
                    echo '<option value="' . esc_attr( $opt_val ) . '" ' . selected( $saved, $opt_val, false ) . '>' . esc_html( $opt_label ) . '</option>';
                }
                echo '</select>';
                if ($desc) echo '<p class="description">' . wp_kses_post($desc) . '</p>';
                echo '</td></tr></table>';
            }
        }
    }
}