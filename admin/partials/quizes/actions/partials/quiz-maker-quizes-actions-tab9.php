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
	
	
	
		
	
	
	
	<table class="ays-intervals-table ays-recommendations-table ui-sortable" id="recommendation-table">
  <thead style="">
    <tr class="ui-state-default">
      <th>Ordering</th>
      <th class="ays_recommendation_min_row ">Min</th>
      <th class="ays_recommendation_max_row ">Max</th>
      <th>Text</th>
      <th>Category</th>
      <th>Actions</th>
    </tr>
  </thead>
  <?php 
		
   $recommendations = !empty($options['recommendations']) ? $options['recommendations']: array([
	   'min' => 0,
	   'max' => 30,
	   'text' => ''
	   
   ]);
  ?>
		
		<?php $i_ = 0; foreach($recommendations as $key => $recommendation): ?>
  <tbody style="" id="recommendation-item-<?= $i_ ?>" data-id="<?= $i_ ?>">
    <tr class="ays-recommendation-row ui-state-default ">
      <td class="ays-sort ui-sortable-handle">
        <i class="ays_fa ays_fa_arrows" aria-hidden="true"></i>
      </td>
      <td class="ays_recommendation_min_row ">
        <input type="number" name="recommendation[<?= $i_ ?>][min]" class="recommendation_min " value="<?= $recommendation['min'] ?? 0 ?>">
      </td>
      <td class="ays_recommendation_max_row ">
        <input type="number" name="recommendation[<?= $i_ ?>][max]" class="recommendation_max " value="<?= $recommendation['max'] ?? 30 ?>">
      </td>
      <td>
        <textarea type="text" name="recommendation[<?= $i_ ?>][text]" class="recommendation_text"><?= stripslashes( wpautop( $recommendation['text'] ?? 0 ) );
 ?></textarea>
      </td>
      <td class="ays_keywords_row">
        <select name="recommendation[<?= $i_ ?>][category]" class="recommendation_category">
		<?php 
		$isFirst = true;
		foreach ($question_categories as $question_category): ?>
          <option 
				  value="<?= $question_category['id']?>" 
				  <?= ($isFirst && !isset($recommendation['category']) || ($recommendation['category'] ??"") == $question_category['id']) ? 'selected=""' : ''?>
				  ><?= $question_category["title"] ?></option>
		<?php $isFirst = false; endforeach; ?> 
        </select>
      </td>
      <td>
        <a href="javascript:void(0)" class="ays-add-recommendation" data-id="0" title="Delete">
          <i class="ays_fa ays_fa_plus_square" aria-hidden="true"></i>
        </a>
		   <a href="javascript:void(0)" class="ays-delete-recommendation" data-id="0" title="Delete">
          <i class="ays_fa ays_fa_minus_square" aria-hidden="true"></i>
        </a> 
      </td>
    </tr>
  </tbody>
		<?php $i_++; endforeach; ?>
</table>
	
	
	
	<script>
		jQuery(document).on('change', '.recommendation_category', function() {
			const value = jQuery(this).val();
			jQuery(this).find('option')
				.prop('selected', false)
				.removeAttr('selected');
			jQuery(this).find(`option[value*="${value}"]`)
				.attr('selected', 'selected')
				.prop('selected', true);
		})
		jQuery(document).on('keyup', '[id*=recommendation-item] input', function() {
			jQuery(this).attr('value', jQuery(this).val())
		});
		 
		jQuery(document).on('click', '[id*=recommendation-item] .ays-delete-recommendation', function() {
			jQuery(this).parents('[id*="recommendation-item"]').remove();
			formatRows();
		});
		jQuery(document).on('click', '[id*=recommendation-item] .ays-add-recommendation', function() {
			const tbody = jQuery(this).parents('[id*="recommendation-item"]');
			const key = jQuery('[id*="recommendation-item-"]').length + 1;
			
			
			jQuery('#recommendation-table').append(
				`
				<tbody style="" id="recommendation-item-${key}" data-id="${key}">
					${tbody.html()}
				</tbody>
				`
			);
			
			jQuery(`#recommendation-item-${key}`)
				.find('.recommendation_min')
				.attr('name', `recommendation[${key}][min]`);
			
			jQuery(`#recommendation-item-${key}`)
				.find('.recommendation_max')
				.attr('name', `recommendation[${key}][max]`);
			
			jQuery(`#recommendation-item-${key}`)
				.find('.recommendation_text')
				.attr('name', `recommendation[${key}][text]`);
			
			jQuery(`#recommendation-item-${key}`)
				.find('.recommendation_category')
				.attr('name', `recommendation[${key}][category]`);
			
			jQuery(`#recommendation-item-${key}`)
				.find('.recommendation_text')
				.html('');
			formatRows();
		});
		
		function formatRows() {
			jQuery(`[id*=recommendation-item-]`).each(function(index, item) {
				jQuery(item)
					.attr('id', `recommendation-item-${index}`)
					.attr('data-id', index);
				
				jQuery(item)
				.find('.recommendation_min')
				.attr('name', `recommendation[${index}][min]`);
			
				jQuery(item)
					.find('.recommendation_max')
					.attr('name', `recommendation[${index}][max]`);

				jQuery(item)
					.find('.recommendation_text')
					.attr('name', `recommendation[${index}][text]`);

				jQuery(item)
					.find('.recommendation_category')
					.attr('name', `recommendation[${index}][category]`);
			});
		}
	</script>
	
	

	
	
	
	
	
	
	<?php
    $x=0;
	foreach ($question_categories as $question_category):
		$ctitle = $question_category["title"]; $id = $x;
		?>

<!--         <div class="form-group row ays_toggle_parent <?php echo $enable_recommend_text ? '' : 'display_none'; ?>"> -->

<!--             <div class="col-sm-4">
                <label for="ays_enable_category_slider">
			        <?php echo __( $ctitle.' Recommendation Messages', $this->plugin_name ) ?>
                    <a class="ays_help" data-toggle="tooltip"
                       title="<?php echo __( 'If you enable this option, you will add recommendation texts based on pass or fail', $this->plugin_name ) ?>">
                        <i class="ays_fa ays_fa_info_circle"></i>
                    </a>
                </label>
            </div> -->

<!--             <div class="col-12 ays_toggle_target ays_divider_left <?php echo $enable_recommend_text ? '' : 'display_none'; ?>"> -->

<!--                 <div class="form-group row"> -->
<!--                     <div class="col-sm-4">
                        <label for="ays_quiz_enable_linkedin_share_button">
							<?php echo __( $ctitle.' Pass Recommendation Message One', $this->plugin_name ) ?>
                            <a class="ays_help" data-toggle="tooltip"
                               title="<?php echo __( '', $this->plugin_name ); ?>">
                                <i class="ays_fa ays_fa_info_circle"></i>
                            </a>
                        </label>
                    </div> -->
<!--                     <div class="col-12">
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
                    </div> -->
<!--                 </div> -->
<!--                 <div class="form-group row">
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
                </div> -->
<!--                 <hr/> -->
<!--             </div> -->
<!--             <hr/> -->
<!--         </div>  -->
<!-- Show the Social buttons -->


	<?php
$x++;
 endforeach; ?>
</div>
