(function ($) {
    let answers = $('#slider-answers').val()
    let slider = new Slider("#slider-answer", {
        ticks: [10, 50, 100, 150, 200],
        ticks_labels: JSON.parse(answers),
        ticks_snap_bounds: 30,
        value:[1,2,3]
    })

     let value = slider.getValue()

    console.log(value)


})( jQuery )