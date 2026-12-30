// The page only calls our backend. The backend calls the public API.
function showHolidays() {
  $('#result').text('Loading…');
  $.ajax({
    url: 'api/holidays.php',
    data: { country: $('#country').val(), year: $('#year').val() },
    dataType: 'json'
  })
    .done(function (data) {
      const list = $('<ul class="list-group list-group-flush">');
      data.holidays.forEach(function (h) {
        list.append($('<li class="list-group-item">').text(h.date + ' (' + h.day + ') - ' + h.name + ' / ' + h.localName));
      });
      $('#result').empty().append(
        $('<h2 class="h5">').text(data.country + ' ' + data.year + ': ' + data.count + ' holidays'),
        list
      );
    })
    .fail(function (xhr) {
      const msg = xhr.responseJSON ? xhr.responseJSON.error : 'The server did not answer.';
      $('#result').empty().append($('<p class="text-danger mb-0">').text(msg));
    });
}

$(function () {
  $('#load').on('click', showHolidays);
  $.getJSON('api/health.php', function (h) { $('#version').text(h.commit); });
  showHolidays();
});
