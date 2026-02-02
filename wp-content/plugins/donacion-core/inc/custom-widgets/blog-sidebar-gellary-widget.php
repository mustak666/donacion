<?php
class Donacion_Instagram_Markup_Widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'donaction_instra_gallery',
            __('Donaction Instagram Gallery', 'donacion'),
            ['description' => __('Instagram gallery widget with dynamic title', 'donacion')]
        );
        
        // Add admin scripts
        add_action('admin_enqueue_scripts', [$this, 'admin_scripts']);
    }
    
    public function admin_scripts($hook) {
        if ('widgets.php' !== $hook) {
            return;
        }
        wp_enqueue_media();
    }

    // FRONTEND
    public function widget($args, $instance) {
        // Get values
        $title = !empty($instance['title']) ? $instance['title'] : 'Instagram Feeds';
        $image_ids = isset($instance['image_ids']) ? $instance['image_ids'] : '';
        $ids_array = !empty($image_ids) ? explode(',', $image_ids) : [];
        
        echo donacian_kses_post($args['before_widget']);

        ?>
        <?php if(!empty($title)):?>
            <div class="sidebar_title">
                <h4 class="sidebar_title_text has_border"><span class="theme-1">//</span><?php echo esc_html($title)?></h4>
            </div>
        <?php endif;?>
        
        <div class="instagram_widget_img_wrapper">
            <?php if (!empty($ids_array)): ?>
                <?php foreach ($ids_array as $image_id): ?>
                    <?php if ($image = wp_get_attachment_image_src($image_id, 'medium')): ?>
                        <a href="#">
                            <img src="<?php echo esc_url($image[0]); ?>" alt="">
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align:center; color:#999; padding:20px;">
                    <?php _e('No images selected.', 'donacion'); ?>
                </p>
            <?php endif; ?>
        </div>
        
        <?php
        echo donacian_kses_post($args['after_widget']);
    }

    // BACKEND FORM
    public function form($instance) {
        // Get saved values with defaults
        $title = !empty($instance['title']) ? $instance['title'] : 'Instagram Feeds';
        $image_ids = isset($instance['image_ids']) ? $instance['image_ids'] : '';
        
        // Widget field IDs
        $title_id = $this->get_field_id('title');
        $title_name = $this->get_field_name('title');
        $image_ids_id = $this->get_field_id('image_ids');
        $image_ids_name = $this->get_field_name('image_ids');
        
        // Parse IDs for display
        $ids_array = !empty($image_ids) ? explode(',', $image_ids) : [];
        ?>
        
        <div class="rion-instagram-widget">
            <!-- Title Field -->
            <p>
                <label for="<?php echo esc_attr($title_id); ?>">
                    <strong><?php _e('Title:', 'donacion'); ?></strong>
                </label>
                <input type="text" 
                       id="<?php echo esc_attr($title_id); ?>" 
                       name="<?php echo esc_attr($title_name); ?>" 
                       value="<?php echo esc_attr($title); ?>" 
                       class="widefat rion-title-field"
                       placeholder="<?php _e('Enter widget title', 'donacion'); ?>">
            </p>
            
            <!-- Image Selection Section -->
            <p>
                <label for="<?php echo esc_attr($image_ids_id); ?>">
                    <strong><?php _e('Select Images:', 'donacion'); ?></strong>
                </label>
            </p>
            
            <!-- Hidden input for storing image IDs -->
            <input type="hidden" 
                   id="<?php echo esc_attr($image_ids_id); ?>" 
                   name="<?php echo esc_attr($image_ids_name); ?>" 
                   value="<?php echo esc_attr($image_ids); ?>" 
                   class="rion-image-ids-field">
            
            <!-- Button to open media library -->
            <button type="button" class="button rion-open-media" 
                    data-target="<?php echo esc_attr($image_ids_id); ?>"
                    style="margin-bottom: 10px;">
                <?php _e('Select Images', 'donacion'); ?>
            </button>
            
            <!-- Image counter -->
            <span class="rion-image-count" style="margin-left: 10px; color: #666;">
                <?php 
                $count = count($ids_array);
                printf(_n('%d image selected', '%d images selected', $count, 'donacion'), $count);
                ?>
            </span>
            
            <!-- Image preview container -->
            <div class="rion-images-preview" 
                 style="display: flex; flex-wrap: wrap; gap: 5px; margin-top: 10px; min-height: 70px; padding: 10px; border: 1px dashed #ccc; border-radius: 4px; background: #f9f9f9;">
                <?php if (!empty($ids_array)): ?>
                    <?php foreach ($ids_array as $id): ?>
                        <?php if ($thumb = wp_get_attachment_image_src($id, 'thumbnail')): ?>
                            <div class="rion-image-item" style="position: relative;">
                                <img src="<?php echo esc_url($thumb[0]); ?>" 
                                     style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px; border: 2px solid #ddd;"
                                     title="<?php echo esc_attr(get_the_title($id)); ?>">
                                <input type="hidden" class="rion-image-id" value="<?php echo esc_attr($id); ?>">
                                <button type="button" class="rion-remove-image" 
                                        style="position: absolute; top: -5px; right: -5px; background: #dc3232; color: white; border: none; border-radius: 50%; width: 20px; height: 20px; cursor: pointer; font-size: 14px; line-height: 1;">×</button>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <!-- Instructions -->
            <p style="margin-top: 5px; font-size: 12px; color: #666;">
                <?php _e('Click "Select Images" to choose from media library. Drag to reorder.', 'donacion'); ?>
            </p>
            
            <!-- Status message -->
            <p class="rion-status" style="margin-top: 5px; font-size: 12px; color: #46b450; display: none;">
                <?php _e('✓ Changes saved', 'donacion'); ?>
            </p>
        </div>

        <script type="text/javascript">
            (function($) {
                'use strict';
                
                // Store media frames
                var mediaFrames = {};
                
                // Initialize when document is ready
                $(document).ready(function() {
                    // Update image count
                    function updateImageCount(widgetContent) {
                        var count = widgetContent.find('.rion-image-item').length;
                        var countText = count === 1 ? 
                            '<?php _e("1 image selected", "donacion"); ?>' : 
                            count + ' <?php _e("images selected", "donacion"); ?>';
                        widgetContent.find('.rion-image-count').text(countText);
                    }
                    
                    // Update hidden field
                    function updateHiddenField(widgetContent) {
                        var ids = [];
                        widgetContent.find('.rion-image-id').each(function() {
                            var id = $(this).val();
                            if (id) ids.push(id);
                        });
                        
                        var hiddenField = widgetContent.find('.rion-image-ids-field');
                        hiddenField.val(ids.join(','));
                        
                        // Update count
                        updateImageCount(widgetContent);
                        
                        // Trigger change for auto-save
                        hiddenField.trigger('change');
                        
                        // Show status
                        var status = widgetContent.find('.rion-status');
                        status.fadeIn(300).delay(1500).fadeOut(300);
                    }
                    
                    // Handle media library button click
                    $('.rion-open-media').on('click', function(e) {
                        e.preventDefault();
                        
                        var button = $(this);
                        var targetId = button.data('target');
                        var widgetContent = button.closest('.widget-content, .widget-inside');
                        var previewContainer = widgetContent.find('.rion-images-preview');
                        var hiddenField = $('#' + targetId);
                        
                        // Get current image IDs
                        var currentIds = hiddenField.val();
                        var selectedIds = currentIds ? currentIds.split(',') : [];
                        
                        // Create or reuse media frame
                        if (!mediaFrames[targetId]) {
                            mediaFrames[targetId] = wp.media({
                                title: '<?php _e("Select Images", "donacion"); ?>',
                                button: {
                                    text: '<?php _e("Select Images", "donacion"); ?>'
                                },
                                multiple: true,
                                library: {
                                    type: 'image'
                                }
                            });
                            
                            // Handle frame selection
                            mediaFrames[targetId].on('select', function() {
                                var selection = mediaFrames[targetId].state().get('selection');
                                var newIds = [];
                                
                                // Get existing IDs from preview
                                previewContainer.find('.rion-image-id').each(function() {
                                    var id = $(this).val();
                                    if (id) newIds.push(id);
                                });
                                
                                // Add new selections
                                selection.each(function(attachment) {
                                    var id = attachment.id;
                                    var url = attachment.attributes.url;
                                    
                                    // Use thumbnail if available
                                    if (attachment.attributes.sizes && attachment.attributes.sizes.thumbnail) {
                                        url = attachment.attributes.sizes.thumbnail.url;
                                    }
                                    
                                    // Check if already exists
                                    if ($.inArray(id.toString(), newIds) === -1) {
                                        newIds.push(id.toString());
                                        
                                        // Add to preview
                                        var imageHtml = '<div class="rion-image-item" style="position: relative;">' +
                                                        '<img src="' + url + '" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px; border: 2px solid #ddd;">' +
                                                        '<input type="hidden" class="rion-image-id" value="' + id + '">' +
                                                        '<button type="button" class="rion-remove-image" style="position: absolute; top: -5px; right: -5px; background: #dc3232; color: white; border: none; border-radius: 50%; width: 20px; height: 20px; cursor: pointer; font-size: 14px; line-height: 1;">×</button>' +
                                                        '</div>';
                                        
                                        previewContainer.append(imageHtml);
                                    }
                                });
                                
                                // Update hidden field
                                updateHiddenField(widgetContent);
                            });
                            
                            // Set initial selection when opening
                            mediaFrames[targetId].on('open', function() {
                                var selection = mediaFrames[targetId].state().get('selection');
                                selection.reset();
                                
                                // Add existing images to selection
                                if (selectedIds.length > 0) {
                                    selectedIds.forEach(function(id) {
                                        var attachment = wp.media.attachment(id);
                                        if (attachment) {
                                            selection.add(attachment);
                                        }
                                    });
                                }
                            });
                        }
                        
                        // Open the media frame
                        mediaFrames[targetId].open();
                    });
                    
                    // Handle image removal
                    $(document).on('click', '.rion-remove-image', function(e) {
                        e.preventDefault();
                        
                        var imageItem = $(this).closest('.rion-image-item');
                        var widgetContent = imageItem.closest('.widget-content, .widget-inside');
                        
                        // Remove the image
                        imageItem.remove();
                        
                        // Update hidden field
                        updateHiddenField(widgetContent);
                    });
                    
                    // Make images sortable
                    $('.rion-images-preview').sortable({
                        placeholder: "ui-state-highlight",
                        update: function(event, ui) {
                            var widgetContent = $(this).closest('.widget-content, .widget-inside');
                            updateHiddenField(widgetContent);
                        }
                    });
                    
                    // Auto-save when title changes
                    $('.rion-title-field').on('change', function() {
                        $(this).trigger('change');
                    });
                    
                    // Initialize image count on load
                    $('.widget-content, .widget-inside').each(function() {
                        updateImageCount($(this));
                    });
                });
                
            })(jQuery);
        </script>
        
        <style type="text/css">
            .rion-images-preview {
                transition: all 0.3s ease;
                min-height: 80px;
            }
            .rion-images-preview:empty::before {
                content: '<?php _e("No images selected. Click the button above to add images.", "donacion"); ?>';
                color: #999;
                font-style: italic;
                width: 100%;
                text-align: center;
                display: block;
                padding: 25px 10px;
            }
            .rion-image-item {
                transition: transform 0.2s ease;
                cursor: move;
            }
            .rion-image-item:hover {
                transform: scale(1.05);
                z-index: 10;
            }
            .rion-remove-image:hover {
                background: #a00 !important;
            }
            .ui-state-highlight {
                background: #f0f0f0;
                border: 2px dashed #ccc;
                height: 60px;
                width: 60px;
                border-radius: 4px;
            }
        </style>
        
        <?php
    }

    // UPDATE/SANITIZE
    public function update($new_instance, $old_instance) {
        $instance = array();
        
        // Sanitize title
        if (isset($new_instance['title'])) {
            $instance['title'] = sanitize_text_field($new_instance['title']);
        } else {
            $instance['title'] = 'Instagram Feeds';
        }
        
        // Sanitize image IDs
        if (isset($new_instance['image_ids'])) {
            // Remove empty values and sanitize
            $ids = explode(',', $new_instance['image_ids']);
            $ids = array_filter($ids, function($id) {
                return !empty($id) && is_numeric($id);
            });
            $instance['image_ids'] = implode(',', $ids);
        } else {
            $instance['image_ids'] = '';
        }
        
        return $instance;
    }
}

// REGISTER WIDGET
add_action('widgets_init', function() {
    register_widget('Donacion_Instagram_Markup_Widget');
});