module.exports = {
  apps: [
    {
      name: "CCTV-Precast",
      script: "ffmpeg",
      args: "-rtsp_transport tcp -i rtsp://admin:Mixer321@113.212.117.125:554/Streaming/Channels/1602 -c:v copy -c:a aac -f hls -hls_time 1 -hls_list_size 2 -hls_flags delete_segments live16.m3u8",
      autorestart: true,
      restart_delay: 5000 // Tunggu 5 detik sebelum restart jika koneksi putus
    },
    {
      name: "CCTV-Gudang_2",
      script: "ffmpeg",
      args: "-rtsp_transport tcp -i rtsp://admin:Mixer321@113.212.117.125:554/Streaming/Channels/402 -c:v copy -c:a aac -f hls -hls_time 1 -hls_list_size 2 -hls_flags delete_segments live4.m3u8",
      autorestart: true,
      restart_delay: 5000
    },
    {C:\ffmpeg\bin
      name: "CCTV-Timbangan",
      script: "ffmpeg",
      args: "-rtsp_transport tcp -i rtsp://admin:Mixer321@113.212.117.125:554/Streaming/Channels/802 -c:v copy -c:a aac -f hls -hls_time 1 -hls_list_size 2 -hls_flags delete_segments live8.m3u8",
      autorestart: true,
      restart_delay: 5000
    },
    {
      name: "CCTV-Gudang",
      script: "ffmpeg",
      args: "-rtsp_transport tcp -i rtsp://admin:Mixer321@113.212.117.125:554/Streaming/Channels/902 -c:v copy -c:a aac -f hls -hls_time 1 -hls_list_size 2 -hls_flags delete_segments live9.m3u8",
      autorestart: true,
      restart_delay: 5000
    },
    {
      name: "CCTV-Gudang_2",
      script: "ffmpeg",
      args: "-rtsp_transport tcp -i rtsp://admin:Mixer321@113.212.117.125:554/Streaming/Channels/1002 -c:v copy -c:a aac -f hls -hls_time 1 -hls_list_size 2 -hls_flags delete_segments live10.m3u8",
      autorestart: true,
      restart_delay: 5000
    },
    
  ]
}