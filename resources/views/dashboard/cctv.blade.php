<!DOCTYPE html>
<html>
<head>
    <title>LIVE CCTV</title>
</head>
<body>

<h2>LIVE CCTV - Channel 1</h2>

<script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>

<video id="cctv" autoplay muted controls style="width:600px"></video>

<script>
    const video = document.getElementById('cctv');

    if (Hls.isSupported()) {
        const hls = new Hls({
            liveSyncDuration: 1,
            lowLatencyMode: true
        });
        hls.loadSource('/hls/live.m3u8');
        hls.attachMedia(video);
    }
</script>

</body>
</html>
