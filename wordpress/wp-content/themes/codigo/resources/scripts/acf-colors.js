(function ($) {
  acf.add_filter('color_picker_args', function (args, $field) {
    args.palettes = [
      '#F1EAE4',
      '#000',
      '#56B7E6',
      '#DCDCDC',
      '#00AF3F',
      '#EBF7EC',
      '#D9D3CD',
      '#F5C2CB',
      '#D1DFEA',
      '#ABDBF3',
      '#6FD6A7',
      '#FEF5E8',
      '#FF6B00',
      '#F97FB5',
      '#A9A4A0',
      '#FFF',
      '#FFB71B'
    ]
    return args;
  });
})(jQuery);
