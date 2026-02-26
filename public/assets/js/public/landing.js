console.log('LANDING');

$('input#date-range').daterangepicker({
  autoUpdateInput: false,
  minDate: moment(),
  autoApply: true,
  minSpan: { days: 1 },
  locale: {
    format: 'DD/MM/YYYY',
    cancelLabel: 'Clear'
  },
  opens: 'center'
}, function (start, end) {
  $('#date-range').val(
    start.format('DD/MM/YYYY') + ' - ' + end.format('DD/MM/YYYY')
  );
});
