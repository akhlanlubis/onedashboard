module.exports = {
  apps: [
    {
      // pm2
      name: "CCTV-Precast-01",
      script: "ffmpeg",
      args: "-rtsp_transport tcp -i rtsp://admin:Mixer321@113.212.117.125:554/Streaming/Channels/102 -c:v copy -c:a aac -f hls -hls_time 1 -hls_list_size 2 -hls_flags delete_segments live1.m3u8",
      autorestart: true,
      restart_delay: 5000
    },
    {
      name: "CCTV-Precast",
      script: "ffmpeg",
      args: "-rtsp_transport tcp -i rtsp://admin:Mixer321@113.212.117.125:554/Streaming/Channels/1602 -c:v copy -c:a aac -f hls -hls_time 1 -hls_list_size 2 -hls_flags delete_segments live1.m3u8",
      autorestart: true,
      restart_delay: 5000 // Tunggu 5 detik sebelum restart jika koneksi putus
    },
    {
      name: "CCTV-Timbangan",
      script: "ffmpeg",
      args: "-rtsp_transport tcp -i rtsp://admin:Mixer321@113.212.117.125:554/Streaming/Channels/802 -c:v copy -c:a aac -f hls -hls_time 1 -hls_list_size 2 -hls_flags delete_segments live2.m3u8",
      autorestart: true,
      restart_delay: 5000
    },
    {
      name: "CCTV-Timbangan-04",
      script: "ffmpeg",
      args: "-rtsp_transport tcp -i rtsp://admin:Mixer321@113.212.117.125:554/Streaming/Channels/402 -c:v copy -c:a aac -f hls -hls_time 1 -hls_list_size 2 -hls_flags delete_segments live3.m3u8",
      autorestart: true,
      restart_delay: 5000
    },
    {
      name: "CCTV-Timbangan-07",
      script: "ffmpeg",
      args: "-rtsp_transport tcp -i rtsp://admin:Mixer321@113.212.117.125:554/Streaming/Channels/702 -c:v copy -c:a aac -f hls -hls_time 1 -hls_list_size 2 -hls_flags delete_segments live4.m3u8",
      autorestart: true,
      restart_delay: 5000
    },
    {
      name: "CCTV-Gudang",
      script: "ffmpeg",
      args: "-rtsp_transport tcp -i rtsp://admin:Mixer321@113.212.117.125:554/Streaming/Channels/902 -c:v copy -c:a aac -f hls -hls_time 1 -hls_list_size 2 -hls_flags delete_segments live5.m3u8",
      autorestart: true,
      restart_delay: 5000
    },
    {
      name: "CCTV-Gudang_2",
      script: "ffmpeg",
      args: "-rtsp_transport tcp -i rtsp://admin:Mixer321@113.212.117.125:554/Streaming/Channels/1002 -c:v copy -c:a aac -f hls -hls_time 1 -hls_list_size 2 -hls_flags delete_segments live6.m3u8",
      autorestart: true,
      restart_delay: 5000
    }
  ]
}

// Divisiit1 -> 10 dari 32
// live_kubang_precast_01

// live_kubang_timbangan_01

// live_kubang_workshop_01