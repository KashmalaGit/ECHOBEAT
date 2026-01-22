<?php 
include 'includes/nav.php';
include('includes/db.php'); // DB connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Echo Beat | Artists</title>

<style>

*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Segoe UI,sans-serif;background:linear-gradient(135deg,#0f172a,#302b63,#24243e);color:#fff;}
.main-content{min-height:100vh;padding:100px 20px 220px;}
.container{max-width:1200px;margin:auto;}
.page-title{text-align:center;font-size:2.6rem;margin-bottom:40px;background:linear-gradient(90deg,#00f5d4,#5f0fff,#ff4d6d);-webkit-background-clip:text;color:transparent;}
.search-box{width:100%;padding:15px;border-radius:14px;border:1px solid rgba(255,255,255,.15);background:rgba(255,255,255,.08);color:white;margin-bottom:35px;}
.artist-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:30px;}
@media(max-width:992px){.artist-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:576px){.artist-grid{grid-template-columns:1fr}}
.artist-card{background:rgba(255,255,255,.08);border-radius:20px;padding:25px;text-align:center;cursor:pointer;transition:.4s;}
.artist-card:hover{transform:translateY(-10px) scale(1.03);box-shadow:0 0 35px rgba(0,245,212,.25);}
.artist-card img{width:140px;height:140px;border-radius:50%;object-fit:cover;margin-bottom:15px;}
.artist-detail{display:none;position:relative;}
.back-btn{background:rgba(255,255,255,.15);border:none;color:white;padding:8px 14px;border-radius:10px;cursor:pointer;margin-bottom:20px;}
.detail-center{text-align:center;}
.detail-img{width:180px;height:180px;border-radius:50%;object-fit:cover;margin:20px auto;box-shadow:0 0 35px rgba(0,245,212,.6);}
.player{position:fixed;bottom:90px;left:50%;transform:translateX(-50%);background:rgba(0,0,0,.9);padding:18px 22px;border-radius:18px;display:none;gap:15px;align-items:center;z-index:9999;}
.player img{width:55px;height:55px;border-radius:12px;}
.play-btn{background:#00f5d4;border:none;width:45px;height:45px;border-radius:50%;cursor:pointer;}
</style>
</head>

<body>
<div class="main-content">
  <div class="container">

    <h1 class="page-title">🎧 Echo Beat Artists</h1>

    <input class="search-box" placeholder="Search artist..." oninput="searchAll(this.value)">

    <div class="artist-grid" id="artistGrid"></div>

    <div class="artist-detail" id="artistDetail">
      <button class="back-btn" onclick="goBack()">← Back</button>

      <div class="detail-center">
        <img id="detailImage" class="detail-img">
        <h2 id="artistName"></h2>
        <p id="artistBio"></p>
      </div>

      <div id="songsContainer"></div>
    </div>

  </div>
</div>

<div class="player" id="player">
  <img id="playerCover">
  <div>
    <div id="playerSong"></div>
    <small id="playerArtist"></small>
  </div>
  <button class="play-btn" onclick="togglePlay()">▶</button>
  <audio id="audio"></audio>
</div>

<script>

const artists = <?php
$result = mysqli_query($conn, "SELECT * FROM artist ORDER BY id DESC");
$artists_arr = [];
while($row = mysqli_fetch_assoc($result)){
 
    $artists_arr[] = [
        "name" => $row['name'],
        "bio" => $row['bio'],
        "image" => "images/".$row['image'],
        "albums" => [] 
    ];
}
echo json_encode($artists_arr);
?>;


const artistGrid=document.getElementById("artistGrid");
const artistDetail=document.getElementById("artistDetail");
const songsContainer=document.getElementById("songsContainer");
const audio=document.getElementById("audio");
const player=document.getElementById("player");
const playerSong=document.getElementById("playerSong");
const playerArtist=document.getElementById("playerArtist");
const playerCover=document.getElementById("playerCover");
const detailImage=document.getElementById("detailImage");
const artistName=document.getElementById("artistName");
const artistBio=document.getElementById("artistBio");

function loadArtists(list){
  artistGrid.innerHTML="";
  list.forEach((a,i)=>{
    artistGrid.innerHTML+=`
      <div class="artist-card" onclick="openArtist(${i})">
        <img src="${a.image}">
        <h3>${a.name}</h3>
        <p>${a.bio}</p>
      </div>`;
  });
}
loadArtists(artists);

function openArtist(i){
  artistGrid.style.display="none";
  artistDetail.style.display="block";
  const a=artists[i];
  detailImage.src=a.image;
  artistName.innerText=a.name;
  artistBio.innerText=a.bio;


  songsContainer.innerHTML="";
  if(a.albums.length>0){
    a.albums.forEach(album=>{
      songsContainer.innerHTML+=`<h3 class="album-title">${album.title}</h3>`;
      album.songs.forEach(song=>{
        songsContainer.innerHTML+=`<div class="song" onclick="playSong('${song.url}','${song.name}','${a.name}','${a.image}')">${song.name}</div>`;
      });
    });
  }
}

function playSong(url,title,artist,cover){
  audio.src=url;
  audio.play();
  player.style.display="flex";
  playerSong.innerText=title;
  playerArtist.innerText=artist;
  playerCover.src=cover;
}

function togglePlay(){
  audio.paused ? audio.play() : audio.pause();
}

function goBack(){
  artistDetail.style.display="none";
  artistGrid.style.display="grid";
}

function searchAll(v){
  v=v.toLowerCase();
  loadArtists(artists.filter(a=>a.name.toLowerCase().includes(v)));
}
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>
