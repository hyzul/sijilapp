<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  html, body {
    width:  {{ $widthPt }}pt;
    height: {{ $heightPt }}pt;
    overflow: hidden;
  }
  img.cert {
    display: block;
    width:  {{ $widthPt }}pt;
    height: {{ $heightPt }}pt;
    object-fit: fill;
  }
</style>
</head>
<body>
  <img class="cert" src="{{ $imageDataUri }}">
</body>
</html>
