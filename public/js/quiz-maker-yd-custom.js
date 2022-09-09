(function ($) {
    'use strict';
    $('.step').each((index, value) => {
        const questionid = $(value).find('.range-container').attr('data-question-id');
        const defaultValue = $(value).find(`#slider-correct-${questionid}`).val();
        const ele = document.querySelector(`#range-slider-${questionid}`);
        const answers = $(value).find(`#slider-value-${questionid}`);

        if (answers.length) {
            let answersId = JSON.parse(answers.val());
            let values = Array.from(Array(answersId.length).keys());
            let slider = new Slider(ele, {
                ticks: values,
                ticks_labels: JSON.parse($(value).find(`#slider-answers-${questionid}`).val()),
                ticks_snap_bounds: 0,
                value: values[answersId.indexOf(defaultValue)],
                ticks_tooltip: false,
                tooltip: 'hide'
            });
            $(`input[name*=ays-question-${questionid}]`).val(defaultValue);
            // listen update on range slide
            slider.on('slideStop', function (event) {
                setSliderValue(questionid, ele.dataset.value);
            });
        }

    });

    function setSliderValue(questionid, value) {
        const answers = $(`#slider-value-${questionid}`);
        const answersId = JSON.parse(answers.val());
        const values = Array.from(Array(answersId.length).keys());
        $(`input[name*=ays-question-${questionid}]`).val(answersId[values.indexOf(parseInt(value, 10))]);
    }

    /*
    *Print result as pdf
    * Add Button to Result Page
    *Send Generated PDF To User as Email
    *Click download button to download in client.
    * Button Restyle
    */


    /*
    * Reset Base64 in localStorage
    * */
    if (localStorage.getItem('yd_pdf') !== null) {
        localStorage.removeItem('yd_pdf')
    }

    /*
    * Generate PDF Function
    * */
    function generate_pdf() {
        const cont = $('.ays_quiz_results_page')
        const element = document.querySelector('.ays-quiz-wrap');
        const quizId = cont.find('form input[name="quiz_id"]').val()
        const email = cont.find('form input[name="ays_user_email"]').val()
        const opt = {
            margin: [0, 0],
            html2canvas: {
                scale: 2,
                scrollX: 250,
                scrollY: 80,
                windowWidth: 760,
                windowHeight: 0,
                dpi: 192,
                letterRendering: true
            },
            jsPDF: {
                unit: 'in',
                format: 'letter',
                orientation: 'portrait',
            }
        };

        html2pdf()
            .set(opt)
            .from(element)
            .toContainer()
            .toPdf().output('datauri')
            .then(function (pdfBase64) {
                localStorage.setItem('yd_pdf', JSON.stringify({pdfBase64}))
                $.ajax({
                    url: quiz_maker_ajax_yd_custom.ajax_url,
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'yd_export_result', pdfBase64,
                        user_email: email,
                        quiz_id: quizId
                    },
                    success: function (response) {
                        if (response.status === 'handshake') {
                            return true
                        } else if (response.status === 'email_error') {
                            return false
                        } else if (response.status === 'file_save_error') {
                            return false
                        } else {
                            return false
                        }
                    }
                })
            }).save();
    }

    /*
    * Send Emails
    * */
    $(document).find('input.ays_finish').on('click', function (e) {
        if ($(document).find('#ays_finish_quiz_2').css('display') === 'block' && $(document).find('.ays-loader').css('display') === 'none') {
            let ays_share_btn_ind = $(`.ays-share-btn`)
            $.each(ays_share_btn_ind, function (index, value) {
                $.fn.removeText = function () {
                    this.each(function () {
                        // Get elements contents
                        var $cont = $(this).contents();

                        // Loop through the contents
                        $cont.each(function () {
                            var $this = $(this);

                            // If it's a text node
                            if (this.nodeType == 3) {
                                $this.remove(); // Remove it
                            } else if (this.nodeType == 1) { // If its an element node
                                $this.removeText(); //Recurse
                            }
                        });
                    });
                }

                $(value).removeText();
            })

            if (window.navigator.onLine) {
                document.body.style.overflow = 'hidden';
                setTimeout(function () {
                    if ($(document).find('div.ays_quiz_results').css('display') === 'block') {
                        document.body.style.overflowY = 'visible';
                        generate_pdf()
                    }

                }, 10000)

            }


        }

    })

    /*
    * Download PDF
    * */
    $(document).on('click', 'button.yd_download_btn', (e) => {
        e.preventDefault()
        let date = new Date(), link = document.createElement('a'),
            file = JSON.parse(localStorage.getItem('yd_pdf')).pdfBase64
        if (localStorage.getItem('yd_pdf') !== null) {
            link.href = file;
            link.download = `svc_score_${date.getTime()}.pdf`;
            setTimeout(() => {
                swal.fire({
                    type: 'success',
                    title: 'Done',
                    text: 'Score Downloaded as PDF',
                });
            }, 2000)
            link.click();

        } else {
            generate_pdf()
        }
    })
})(jQuery);