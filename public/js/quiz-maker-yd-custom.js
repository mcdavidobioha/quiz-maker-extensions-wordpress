(function ($) {
    let answers = $('#slider-answers').val(), id = JSON.parse(document.querySelector('#slider-value').value), weight = JSON.parse(document.querySelector('#slider-weight').value), parseId= id=>id.map(Number)
    let parent = $('.ays-quiz-container');
    let quizId = parent.find('input[name="ays_quiz_id"]').val();
    let form = parent.find('form');

    let weightgain = []

    for (let x=0; x< parseId(weight); x++){

        console.log(x)
    }


    let selector = document.querySelectorAll("#slider-answer");

    selector.forEach((value, index)=>{
        console.log(value, index)
        let slider = new Slider(value, {

            // max:100,
            selection: 'before',
            step: 1,
            enabled: true,
            range: true,
            focus: true,
            ticks: parseId(weight),
            ticks_labels: JSON.parse(answers),
            ticks_snap_bounds: 0,
            ticks_positions: [25, 50, 75, 100],
            // value: parseId(id),


        })

        slider.setValue(parseId(id))
        console.log(slider)
        console.log(parseId(id))

        slider.on('slideStart', (event) => {
            // console.log(event)
        })
        slider.on('slide', (event) => {
            console.log(event)
        })
        slider.on('slideStop', (event) => {
            let endScore = document.createElement('input')
            endScore.value = event
            endScore.id = 'slider_answer_'+index
            endScore.setAttribute('type', 'hidden')
            endScore.setAttribute('name', `slider_answer_${index}`)
            form.find('div.range-container').append(endScore)
        })

    })


})( jQuery )