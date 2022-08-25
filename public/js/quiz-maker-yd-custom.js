(function ($) {
    let answers = $('#slider-answers').val(), id = JSON.parse(document.querySelector('#slider-value').value), weight = JSON.parse(document.querySelector('#slider-weight').value), parseId= id=>id.map(Number)
    let parent = $('.ays-quiz-container');
    let quizId = parent.find('input[name="ays_quiz_id"]').val();
    let form = parent.find('form');

    const endScore = document.createElement('input')
    endScore.setAttribute('type', 'hidden')


    let selector = document.querySelectorAll("#slider-answer");

    selector.forEach((value, index)=>{
        let slider = new Slider(value, {

            selection: 'before',
            step: 1,
            enabled: true,
            range: true,
            focus: true,
            ticks: parseId(weight),
            ticks_labels: JSON.parse(answers),
            ticks_snap_bounds: 0,
            ticks_positions: [25, 50, 75, 100],

        })
        slider.setValue(parseId(id))


    })


})( jQuery )