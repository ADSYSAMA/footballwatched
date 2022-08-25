(function ($, Drupal, drupalSettings) {

    Drupal.behaviors.fotmob = {
        attach:function (context) {
            console.log('-testt')
            $('input[name="date"]').once('fotmob-date').change(function () {
                console.log('test')
                console.log($(this).val())
            });
        }
    };

})(jQuery, Drupal, drupalSettings);