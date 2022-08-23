(function ($) {


        console.log('enable me')
    let slider = new Slider("#slider-answer", {
        ticks: [0, 100, 200, 300, 400],
        ticks_labels: ['$0', '$100', '$200', '$300', '$400'],
        ticks_snap_bounds: 30
    })
     let value = slider.getValue()
    console.log(value)


})( jQuery )