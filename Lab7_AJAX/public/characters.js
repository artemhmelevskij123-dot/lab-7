let characters = [];
let sortKey = 'name';
function renderTable() {
    const sorted = [...characters].sort((a, b) =>
        String(a[sortKey] ?? '').localeCompare(String(b[sortKey] ?? ''), 'uk', {sensitivity: 'base'})
    );
    $('#rows').empty();
    sorted.forEach(character => {
        const row = $('<tr>');
        row.append($('<td>').text(character.name ?? '—'));
        row.append($('<td>').text(character.affiliation ?? '—'));
        $('#rows').append(row);
    });
}
function loadTable() {
    $('#refresh').prop('disabled', true);
    $('#table-status').text('Завантаження…');
    $.ajax({
        url: 'characters-api.php',
        method: 'GET',
        dataType: 'json',
        cache: false,
        timeout: 15000
    }).done(function (response) {
        characters = response;
        renderTable();
        $('#table-status').text('Записів: ' + characters.length);
    }).fail(function (xhr) {
        $('#table-status').text(xhr.responseJSON?.message || 'API недоступний. Спробуйте пізніше.');
    }).always(function () {
        $('#refresh').prop('disabled', false);
    });
}
$('#refresh').on('click', loadTable);
$('#sort-name').on('click', function () { sortKey = 'name'; renderTable(); });
$('#sort-affiliation').on('click', function () { sortKey = 'affiliation'; renderTable(); });
loadTable();
