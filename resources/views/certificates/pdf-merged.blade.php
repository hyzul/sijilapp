<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  html, body { background: #fff; }
  .page {
    width:  {{ $widthPt }}pt;
    height: {{ $heightPt }}pt;
    overflow: hidden;
    page-break-after: always;
  }
  .page:last-child { page-break-after: avoid; }
  .page img {
    display: block;
    width:  100%;
    height: 100%;
    object-fit: fill;
  }
</style>
</head>
<body>
@foreach ($pages as $dataUri)
  <div class="page">
    <img src="{{ $dataUri }}">
  </div>
@endforeach
</body>
</html>
