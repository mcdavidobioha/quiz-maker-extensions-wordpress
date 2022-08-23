(function ($) {
    let answers = $('#slider-answers').val(), id = JSON.parse(document.querySelector('#slider-value').value), weight = JSON.parse(document.querySelector('#slider-weight').value), parseId= id=>id.map(Number)

    let weightgain = []

    for (let x=0; x< parseId(weight); x++){

        console.log(x)
    }

    let slider = new Slider("#slider-answer", {
        ticks: parseId(weight),
        ticks_labels: JSON.parse(answers),
        ticks_snap_bounds: 30,
        value:   parseId(id),
    })

    slider.on('slideStart', (event)=> {
        // console.log(event)
    })
    slider.on('slideStop', (event)=> {
        console.log(event)
        slider.getValue()
    })



})( jQuery )