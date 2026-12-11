<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="robots" content="noindex">
<title>Заявки — MERIT KVARS</title>
<style>body{font:14px system-ui;margin:24px}table{border-collapse:collapse;width:100%}td,th{border:1px solid #ddd;padding:6px;text-align:left;vertical-align:top}th{background:#f3f3f3;position:sticky;top:0}</style>
</head>
<body>
<h1>Заявки ({{ $leads->count() }})</h1>
<p><a href="?download=1">Скачать CSV</a></p>
<table>
  <tr>@foreach ($columns as $h)<th>{{ $h }}</th>@endforeach</tr>
  @foreach ($leads as $lead)
    <tr>
      <td>{{ $lead->created_at?->format('Y-m-d H:i:s') }}</td>
      <td>{{ $lead->lang }}</td>
      <td>{{ $lead->product }}</td>
      <td>{{ $lead->volume }}</td>
      <td>{{ $lead->city }}</td>
      <td>{{ $lead->name }}</td>
      <td>{{ $lead->company }}</td>
      <td>{{ $lead->phone }}</td>
      <td>{{ $lead->regular ? 'yes' : 'no' }}</td>
      <td>{!! nl2br(e($lead->comment)) !!}</td>
      <td>{{ $lead->page }}</td>
      <td>{{ $lead->ip }}</td>
    </tr>
  @endforeach
</table>
</body>
</html>
