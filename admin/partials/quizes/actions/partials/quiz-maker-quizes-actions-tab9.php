<div id="tab9" class="ays-quiz-tab-content <?php echo ( $ays_quiz_tab == 'tab9' ) ? 'ays-quiz-tab-content-active' : ''; ?>">
    <p class="ays-subtitle"><?php echo __( 'Quiz Recommendation settings', $this->plugin_name ) ?></p>

    <div class="form-group row">
        <div class="col-sm-4">
            <label for="ays_enable_category_result">
				<?php echo __('Enable Question Category Result',$this->plugin_name)?>
                <a class="ays_help" data-toggle="tooltip" title="<?php echo __('If you enable this option, your quiz will have a stepper oprion to skip to each cateory',$this->plugin_name)?>">
                    <i class="ays_fa ays_fa_info_circle"></i>
                </a>
            </label>
        </div>
        <div class="col-sm-8">
            <input type="checkbox" id="ays_enable_category_result" name="ays_enable_category_result" value="on" <?php echo $enable_category_result ? 'checked' : ''; ?>/>
        </div>
    </div>
    <hr/>
    <div class="form-group row">
        <div class="col-sm-4">
            <label for="ays_enable_recommendation_text">
				<?php echo __( 'Enable Recommendation Text', $this->plugin_name ) ?>
                <a class="ays_help" data-toggle="tooltip"
                   title="<?php echo __( 'If you enable this option, you will add recommendation texts based on pass or fail', $this->plugin_name ) ?>">
                    <i class="ays_fa ays_fa_info_circle"></i>
                </a>
            </label>
        </div>
        <div class="col-sm-8">
            <input type="checkbox" id="ays_enable_recommend_text" name="ays_enable_recommend_text"
                   value="on" <?php echo $enable_recommend_text ? 'checked' : ''; ?>/>
        </div>
    </div>

    <hr>
	<?php
    $x=0;
	foreach ($question_categories as $question_category):
		$ctitle = $question_category["title"]; $id = $x;
		?>

        <div class="form-group row ays_toggle_parent <?php echo $enable_recommend_text ? '' : 'display_none'; ?>">

            <div class="col-sm-4">
                <label for="ays_enable_category_slider">
			        <?php echo __( $ctitle.' Recommendation Messages', $this->plugin_name ) ?>
                    <a class="ays_help" data-toggle="tooltip"
                       title="<?php echo __( 'If you enable this option, you will add recommendation texts based on pass or fail', $this->plugin_name ) ?>">
                        <i class="ays_fa ays_fa_info_circle"></i>
                    </a>
                </label>
            </div>

            <div class="col-sm-7 ays_toggle_target ays_divider_left <?php echo $enable_recommend_text ? '' : 'display_none'; ?>">

                <div class="form-group row">
                    <div class="col-sm-4">
                        <label for="ays_quiz_enable_linkedin_share_button">
							<?php echo __( $ctitle.' Pass Recommendation Message One', $this->plugin_name ) ?>
                            <a class="ays_help" data-toggle="tooltip"
                               title="<?php echo __( '', $this->plugin_name ); ?>">
                                <i class="ays_fa ays_fa_info_circle"></i>
                            </a>
                        </label>
                    </div>
                    <div class="col-sm-8">
                        <div class="editor">
		                    <?php
		                    $content   = stripslashes( wpautop( ( isset( $options[$x]['recommend_message_pass_one'] ) ) ? $options[$x]['recommend_message_pass_one'] : '' ) );
		                    $editor_id = 'ays_category_pass_recommend_one'.$id;
		                    $settings  = array(
			                    'editor_height'  => $quiz_wp_editor_height,
			                    'textarea_name'  => 'ays_category_pass_recommend_one'.$id,
			                    'editor_class'   => 'ays-textarea',
			                    'media_elements' => false
		                    );
		                    wp_editor( $content, $editor_id, $settings );

		                    ?>
                        </div>
                        <input hidden name="rid-<?php echo $id ?>" value="<?php echo $question_category['id']?>">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-4">
                        <label for="ays_quiz_enable_linkedin_share_button">
							<?php echo __( $ctitle.' Pass Recommendation Message Two', $this->plugin_name ) ?>
                            <a class="ays_help" data-toggle="tooltip"
                               title="<?php echo __( '', $this->plugin_name ); ?>">
                                <i class="ays_fa ays_fa_info_circle"></i>
                            </a>
                        </label>
                    </div>
                    <div class="col-sm-8">
                        <div class="editor">
		                    <?php
		                    $content   = stripslashes( wpautop( ( isset( $options[$x]['recommend_message_pass_two'] ) ) ? $options[$x]['recommend_message_pass_two'] : '' ) );
		                    $editor_id = 'ays_category_pass_recommend_two'.$id;
		                    $settings  = array(
			                    'editor_height'  => $quiz_wp_editor_height,
			                    'textarea_name'  => 'ays_category_pass_recommend_two'.$id,
			                    'editor_class'   => 'ays-textarea',
			                    'media_elements' => false
		                    );
		                    wp_editor( $content, $editor_id, $settings );
		                    ?>
                        </div>
                        <input hidden name="rid-<?php echo $id ?>" value="<?php echo $question_category['id']?>">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-4">
                        <label for="ays_quiz_enable_linkedin_share_button">
							<?php echo __( $ctitle.' Fail Recommendation Message One', $this->plugin_name ) ?>
                            <a class="ays_help" data-toggle="tooltip"
                               title="<?php echo __( '', $this->plugin_name ); ?>">
                                <i class="ays_fa ays_fa_info_circle"></i>
                            </a>
                        </label>
                    </div>
                    <div class="col-sm-8">
                        <div class="editor">
		                    <?php
		                    $content   = stripslashes( wpautop( ( isset( $options[$x]['recommend_message_fail_one'] ) ) ? $options[$x]['recommend_message_fail_one'] : '' ) );
		                    $editor_id = 'ays_category_fail_recommend_one'.$id;
		                    $settings  = array(
			                    'editor_height'  => $quiz_wp_editor_height,
			                    'textarea_name'  => 'ays_category_fail_recommend_one'.$id,
			                    'editor_class'   => 'ays-textarea',
			                    'media_elements' => false
		                    );
		                    wp_editor( $content, $editor_id, $settings );
		                    ?>
                        </div>
                        <input hidden name="rid-<?php echo $id ?>" value="<?php echo $question_category['id']?>">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-4">
                        <label for="ays_quiz_enable_linkedin_share_button">
							<?php echo __( $ctitle.' Fail Recommendation Message Two', $this->plugin_name ) ?>
                            <a class="ays_help" data-toggle="tooltip"
                               title="<?php echo __( 'Display LinkedIn social button so that the users can share the page on which your quiz is posted.', $this->plugin_name ); ?>">
                                <i class="ays_fa ays_fa_info_circle"></i>
                            </a>
                        </label>
                    </div>
                    <div class="col-sm-8">
                        <div class="editor">
		                    <?php
		                    $content   = stripslashes( wpautop( ( isset($options[$x]['recommend_message_fail_two'] ) ) ? $options[$x]['recommend_message_fail_two'] : '' ) );
		                    $editor_id = 'ays_category_fail_recommend_two'.$id;
		                    $settings  = array(
			                    'editor_height'  => $quiz_wp_editor_height,
			                    'textarea_name'  => 'ays_category_fail_recommend_two'.$id,
			                    'editor_class'   => 'ays-textarea',
			                    'media_elements' => false
		                    );
		                    wp_editor( $content, $editor_id, $settings );
		                    ?>
                        </div>
                        <input hidden name="rid-<?php echo $id ?>" value="<?php echo $question_category['id']?>">
                    </div>
                </div>
                <hr/>
            </div>
            <hr/>
        </div> <!-- Show the Social buttons -->


	<?php
$x++;
 endforeach; ?>
</div>
