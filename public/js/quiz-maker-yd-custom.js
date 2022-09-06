(function ($) {
	
	$('.step').each((index, value) => {
		const questionid = $(value).find('.range-container').attr('data-question-id');
		const defaultValue = $(value).find(`#slider-correct-${questionid}`).val();
		const ele = document.querySelector(`#range-slider-${questionid}`);
		const answers = $(value).find(`#slider-value-${questionid}`);
		
		if(answers.length) {
			let answersId = JSON.parse(answers.val());
			let values = Array.from(Array(answersId.length).keys());
			let slider = new Slider(ele, {
				ticks: values,
				ticks_labels: JSON.parse($(value).find(`#slider-answers-${questionid}`).val()),
				ticks_snap_bounds: 0,
				value: values[answersId.indexOf(defaultValue)],
				ticks_tooltip: false,
				tooltip:  'hide'
			});
			$(`input[name*=ays-question-${questionid}]`).val(defaultValue);
			// listen update on range slide
			slider.on('slideStop', function(event) {
				setSliderValue(questionid, ele.dataset.value);
			});
		}
		
	});

	function setSliderValue(questionid, value) {
		const answers = $(`#slider-value-${questionid}`);
		const answersId = JSON.parse(answers.val());
		const values = Array.from(Array(answersId.length).keys());;
		$(`input[name*=ays-question-${questionid}]`).val(answersId[values.indexOf(parseInt(value, 10))]);
	}

})( jQuery )