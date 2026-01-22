<?php
include 'includes/nav.php';
include 'includes/db.php';

$sql = "SELECT * FROM audios WHERE status = 1 ORDER BY id DESC";
$audios = mysqli_query($conn, $sql);

if(!$audios){
    die("Query failed: " . mysqli_error($conn));
}

$artist_sql = "SELECT DISTINCT artist FROM audios WHERE artist != '' AND status = 1 ORDER BY artist";
$artists_result = mysqli_query($conn, $artist_sql);
$artists = [];
while($artist_row = mysqli_fetch_assoc($artists_result)){
    $artists[] = $artist_row['artist'];
}

$category_sql = "SELECT DISTINCT category FROM videos WHERE category != '' AND status = 1 ORDER BY category";
    $categories_result = mysqli_query($conn, $category_sql);
    $categories = [];
    while($cat_row = mysqli_fetch_assoc($categories_result)){
        $categories[] = $cat_row['category'];
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Music Album Player</title>
    <style>
        * {
            /* margin: 0;
            padding: 0; */
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;

        }

        :root {
            --primary: #6a11cb;
            --secondary: #2575fc;
            --accent: #00b09b;
            --dark: #0f172a;
            --darker: #0a0f1c;
            --light: #f8fafc;
            --gray: #94a3b8;
        }
body {
    background: linear-gradient(135deg, var(--darker) 0%, var(--dark) 100%);
    color: var(--light);
    min-height: 100vh;
    margin: 0;
    padding: 0;
}
.main-content {
            margin-top: 150px;
            padding-top: 0;
        }
        

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding:20px;
          
        }
/* 
   
        header {
            text-align: center;
            padding: 30px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        } */

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .logo-icon {
            font-size: 2.5rem;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        header h1 {
            font-size: 2.8rem;
            background: linear-gradient(to right, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 10px;
        }

        header p {
            color: var(--gray);
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        /* FILTER SECTION */
        .filter-section {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .filter-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .filter-header h2 {
            font-size: 1.5rem;
            color: var(--light);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filter-controls {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .search-box {
            position: relative;
            min-width: 250px;
        }

        .search-box input {
            width: 100%;
            padding: 12px 20px 12px 45px;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 30px;
            color: var(--light);
            font-size: 1rem;
            transition: all 0.3s;
        }

        .search-box input:focus {
            border-color: var(--primary);
            outline: none;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
        }

        .clear-filters {
            padding: 12px 20px;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            border-radius: 30px;
            color: var(--light);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .clear-filters:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .filter-groups {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            margin-top: 15px;
        }

        .filter-group {
            flex: 1;
            min-width: 250px;
        }

        .filter-group h3 {
            font-size: 1.1rem;
            margin-bottom: 12px;
            color: #b0b7d1;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .filter-btn {
            padding: 8px 16px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            color: var(--light);
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s;
            white-space: nowrap;
        }

        .filter-btn:hover {
            background: rgba(106, 147, 255, 0.2);
            transform: translateY(-2px);
        }

        .filter-btn.active {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            border-color: transparent;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(106, 17, 203, 0.3);
        }

        .filter-stats {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--gray);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filter-stats .badge {
            background: var(--primary);
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
        }

     
        .player-section {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .now-playing {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
            padding: 20px;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 12px;
        }

        .now-playing-cover {
            width: 100px;
            height: 100px;
            border-radius: 10px;
            object-fit: cover;
            margin-right: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
        }

        .now-playing-info {
            flex-grow: 1;
        }

        .now-playing-info h3 {
            font-size: 1.5rem;
            margin-bottom: 5px;
        }

        .now-playing-info p {
            color: var(--gray);
            margin-bottom: 8px;
        }

        .player-controls {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 20px;
        }

        .control-buttons {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .control-btn {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            font-size: 1.2rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .control-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.1);
        }

        .play-btn {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            width: 60px;
            height: 60px;
            font-size: 1.5rem;
        }

        .play-btn:hover {
            box-shadow: 0 0 20px rgba(106, 17, 203, 0.5);
        }

        .progress-container {
            flex-grow: 1;
            margin: 0 20px;
        }

        .progress-bar {
            width: 100%;
            height: 6px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 3px;
            cursor: pointer;
            overflow: hidden;
            margin-bottom: 5px;
        }

        .progress {
            height: 100%;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            width: 0%;
            transition: width 0.1s;
        }

        .time-display {
            display: flex;
            justify-content: space-between;
            font-size: 0.9rem;
            color: var(--gray);
        }

        .volume-control {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .volume-slider {
            width: 100px;
            height: 4px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 2px;
            cursor: pointer;
        }

        .volume-progress {
            height: 100%;
            background: white;
            width: 70%;
            border-radius: 2px;
        }

        /* MUSIC GRID SECTION */
        .music-section {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .music-section h2 {
            font-size: 1.8rem;
            color: var(--light);
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
        }

        .music-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }

        .music-card {
            background: rgba(0, 0, 0, 0.3);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            cursor: pointer;
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            opacity: 1;
            transform: scale(1);
        }

        .music-card.hidden {
            display: none;
        }

        .music-card.filtered-out {
            opacity: 0.3;
            transform: scale(0.95);
            pointer-events: none;
        }

        .music-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
            border-color: rgba(106, 147, 255, 0.5);
        }

        .music-card.playing {
            border-color: var(--accent);
            box-shadow: 0 0 0 2px var(--accent);
        }

        .music-cover {
            position: relative;
            width: 100%;
            height: 180px;
            overflow: hidden;
            background: #000;
        }

        .music-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .music-card:hover .music-cover img {
            transform: scale(1.1);
        }

        .music-cover i {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 3rem;
            color: white;
            opacity: 0.8;
            text-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            transition: all 0.3s ease;
        }

        .music-card:hover .music-cover i {
            transform: translate(-50%, -50%) scale(1.2);
            color: var(--accent);
        }

        .music-card-content {
            padding: 20px;
        }

        .music-card-content h4 {
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: var(--light);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .music-card-meta {
            display: flex;
            justify-content: space-between;
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 12px;
        }

        .music-card-album {
            display: inline-block;
            padding: 6px 12px;
            background: rgba(106, 147, 255, 0.2);
            color: var(--secondary);
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .no-music-message {
            text-align: center;
            padding: 60px 20px;
            color: var(--gray);
            font-size: 1.2rem;
            grid-column: 1 / -1;
            display: none;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .filter-groups {
                flex-direction: column;
            }
            
            .filter-group {
                min-width: 100%;
            }
            
            .search-box {
                min-width: 100%;
            }
            
            .music-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
            
            .now-playing {
                flex-direction: column;
                text-align: center;
            }
            
            .now-playing-cover {
                margin-right: 0;
                margin-bottom: 15px;
            }
        }

        @media (max-width: 480px) {
            .music-grid {
                grid-template-columns: 1fr;
            }
            
            .filter-buttons {
                justify-content: center;
            }
            
            .player-controls {
                flex-direction: column;
                gap: 20px;
            }
            
            .control-buttons {
                order: 2;
            }
            
            .progress-container {
                order: 1;
                width: 100%;
            }
            
            .volume-control {
                order: 3;
                width: 100%;
                justify-content: center;
            }
        }
        .audio-player{
    position: relative;
    z-index: 10;
    pointer-events: auto;
}
.card{
    pointer-events: auto;
}

    </style>
</head>
<body>
      
    <div class="main-content">
    <div class="container">
        <!-- <header>
            <div class="logo">
                <i class="fas fa-music logo-icon"></i>
                <h1>Music Player Pro</h1>
            </div>
            <p>Listen to your favorite music with high-quality audio experience</p>
        </header> -->
       
        <!-- FILTER SECTION -->
        <section class="filter-section">
            <div class="filter-header">
                <h2><i class="fas fa-filter"></i> Filter Music</h2>
                <div class="filter-controls">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Search music...">
                    </div>
                    <button class="clear-filters" id="clearFilters">
                        <i class="fas fa-times-circle"></i>
                        Clear Filters
                    </button>
                </div>
            </div>
            
            <div class="filter-groups">
                <!-- Artist Filter -->
                <div class="filter-group">
                    <h3><i class="fas fa-user"></i> Filter by Artist</h3>
                    <div class="filter-buttons" id="artistFilter">
                        <button class="filter-btn active" data-artist="all">All Artists</button>
                        <?php foreach($artists as $artist): ?>
                        <button class="filter-btn" data-artist="<?php echo htmlspecialchars($artist); ?>">
                            <?php echo htmlspecialchars($artist); ?>
                        </button>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Album Filter -->
                <div class="filter-group">
                    <h3><i class="fas fa-compact-disc"></i> Filter by Album</h3>
                    <div class="filter-buttons" id="categoryFilter">
                        <button class="filter-btn active" data-category="all">All categories</button>
                        <?php foreach($categories as $categories): ?>
                        <button class="filter-btn" data-category="<?php echo htmlspecialchars($categories); ?>">
                            <?php echo htmlspecialchars($categories); ?>
                        </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <div class="filter-stats">
                <span>Showing: </span>
                <span class="badge" id="musicCount">0</span>
                <span id="filterStatus">songs</span>
            </div>
        </section>
        
     
        <section class="player-section">
            <div class="now-playing" id="nowPlaying">
                <img id="currentAlbumCover" src="https://images.unsplash.com/photo-1511379938547-c1f69419868d" 
                     class="now-playing-cover" alt="Album Cover">
                <div class="now-playing-info">
                    <h3 id="currentSongTitle">Select a song to play</h3>
                    <p id="currentArtist">Artist</p>
                    <p id="currentAlbum">Album</p>
                </div>
            </div>
            
            <div class="player-controls">
                <div class="control-buttons">
                    <button class="control-btn" id="prevBtn" onclick="playPrev()">
                        <i class="fas fa-step-backward"></i>
                    </button>
                    <button class="control-btn play-btn" id="playBtn" onclick="togglePlay()">
                        <i class="fas fa-play" id="playIcon"></i>
                    </button>
                    <button class="control-btn" id="nextBtn" onclick="playNext()">
                        <i class="fas fa-step-forward"></i>
                    </button>
                </div>

                <div class="progress-container">
                    <div class="progress-bar" id="progressBar" onclick="seekAudio(event)">
                        <div class="progress" id="progress"></div>
                    </div>
                    <div class="time-display">
                        <span id="currentTime">0:00</span>
                        <span id="totalTime">0:00</span>
                    </div>
                </div>

                <div class="volume-control">
                    <i class="fas fa-volume-up" id="volumeIcon"></i>
                    <div class="volume-slider" id="volumeSlider" onclick="changeVolume(event)">
                        <div class="volume-progress" id="volumeProgress"></div>
                    </div>
                </div>
            </div>
        </section>
        
<section class="music-section">
    <h2><i class="fas fa-music"></i> Music Library</h2>
    
    <div class="music-grid" id="musicGrid">
        <?php 
        if(isset($audios) && mysqli_num_rows($audios) > 0){ 
            $audioIndex = 0;
            while($row = mysqli_fetch_assoc($audios)){ 
                $audioIndex++;
        
                $audioPath = 'audios/' . $row['audio_file'];
                
          
                $thumbnailFile = isset($row['thumbnail']) ? trim($row['thumbnail']) : '';
                $thumbnailPath = '';
                
                if(!empty($thumbnailFile)) {
                  
                    $possiblePaths = [
                        '../thumbnails/' . $thumbnailFile,
                        'thumbnails/' . $thumbnailFile,
                        '../uploads/thumbnails/' . $thumbnailFile,
                        'uploads/thumbnails/' . $thumbnailFile,
                        $thumbnailFile  
                    ];
                    
                    foreach($possiblePaths as $path) {
                        if(file_exists($path)) {
                            $thumbnailPath = $path;
                            break;
                        }
                    }
                }
                
                if(empty($thumbnailPath)) {
                    $thumbnailPath = 'https://images.unsplash.com/photo-1511379938547-c1f69419868d';
                }
        ?>
        
        <div class="music-card" 
             data-index="<?php echo $audioIndex; ?>"
             data-artist="<?php echo htmlspecialchars($row['artist'] ?? ''); ?>"
             data-album="<?php echo htmlspecialchars($row['album'] ?? ''); ?>"
             data-title="<?php echo htmlspecialchars(strtolower($row['title'] ?? '')); ?>"
             data-search="<?php echo htmlspecialchars(strtolower(($row['title'] ?? '') . ' ' . ($row['artist'] ?? '') . ' ' . ($row['album'] ?? ''))); ?>">
            
            <div class="music-cover" 
                 onclick="playAudio(
                    '<?php echo $audioPath; ?>',
                    '<?php echo addslashes($row['title'] ?? ''); ?>',
                    '<?php echo addslashes($row['artist'] ?? ''); ?>',
                    '<?php echo addslashes($row['album'] ?? ''); ?>',
                    '<?php echo $thumbnailPath; ?>',
                    this.closest('.music-card')
                 )">
                
            
                <img src="<?php echo $thumbnailPath; ?>" 
                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1511379938547-c1f69419868d';"
                     alt="<?php echo htmlspecialchars($row['title'] ?? ''); ?>">
                
                <i class="fas fa-play-circle"></i>
            </div>
            
            <div class="music-card-content">
                <h4><?php echo htmlspecialchars($row['title'] ?? 'No Title'); ?></h4>
                <div class="music-card-meta">
                    <span class="music-artist"><?php echo htmlspecialchars($row['artist'] ?? 'Unknown Artist'); ?></span>
                    <span class="music-card-album music-album">
                        <?php echo htmlspecialchars($row['album'] ?? 'No Album'); ?>
                    </span>
                </div>
                <div class="music-actions">
                    <button class="control-btn btn-sm" onclick="playAudio(
                        '<?php echo $audioPath; ?>',
                        '<?php echo addslashes($row['title'] ?? ''); ?>',
                        '<?php echo addslashes($row['artist'] ?? ''); ?>',
                        '<?php echo addslashes($row['album'] ?? ''); ?>',
                        '<?php echo $thumbnailPath; ?>',
                        this.closest('.music-card')
                    )">
                        <i class="fas fa-play"></i> Play
                    </button>
                </div>
            </div>
        </div>
        
        <?php 
            } 
        } else { 
        ?>
        <div class="no-music-message" id="noMusicMessage">
            <i class="fas fa-music-slash"></i>
            <p>No music uploaded yet</p>
            <p style="font-size: 0.9rem; margin-top: 10px; color: #aaa;">
                Please upload music from admin panel first.
            </p>
        </div>
        <?php } ?>
    </div>
</section>
    </div>
        </div>

    <audio id="audioPlayer" preload="metadata"></audio>

    <script>
    
        const audioPlayer = document.getElementById('audioPlayer');
        const playBtn = document.getElementById('playBtn');
        const playIcon = document.getElementById('playIcon');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const progressBar = document.getElementById('progressBar');
        const progress = document.getElementById('progress');
        const currentTimeEl = document.getElementById('currentTime');
        const totalTimeEl = document.getElementById('totalTime');
        const volumeSlider = document.getElementById('volumeSlider');
        const volumeProgress = document.getElementById('volumeProgress');
        const volumeIcon = document.getElementById('volumeIcon');
        const currentAlbumCover = document.getElementById('currentAlbumCover');
        const currentSongTitle = document.getElementById('currentSongTitle');
        const currentArtist = document.getElementById('currentArtist');
        const currentAlbum = document.getElementById('currentAlbum');
     
        const searchInput = document.getElementById('searchInput');
        const clearFiltersBtn = document.getElementById('clearFilters');
        const musicGrid = document.getElementById('musicGrid');
        const noMusicMessage = document.getElementById('noMusicMessage');
        const musicCountBadge = document.getElementById('musicCount');
        const filterStatus = document.getElementById('filterStatus');
   
        let currentPlayingCard = null;
        let activeFilters = {
            artist: 'all',
            album: 'all',
            search: ''
        };
        let musicQueue = [];
        let currentQueueIndex = -1;
        
        
        document.addEventListener('DOMContentLoaded', function() {
            initFilters();
            initAudioPlayer();
            updateMusicCount();
        });
        
     
        function initFilters() {
           
            document.querySelectorAll('#artistFilter .filter-btn').forEach(btn => {
                btn.addEventListener('click', function() {
          
                    document.querySelectorAll('#artistFilter .filter-btn').forEach(b => {
                        b.classList.remove('active');
                    });
               
                    this.classList.add('active');
                    activeFilters.artist = this.dataset.artist;
                    filterMusic();
                });
            });
            
            document.querySelectorAll('#albumFilter .filter-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                   
                    document.querySelectorAll('#albumFilter .filter-btn').forEach(b => {
                        b.classList.remove('active');
                    });
              
                    this.classList.add('active');
                    activeFilters.album = this.dataset.album;
                    filterMusic();
                });
            });
            
            searchInput.addEventListener('input', function() {
                activeFilters.search = this.value.toLowerCase().trim();
                filterMusic();
            });
            

            clearFiltersBtn.addEventListener('click', function() {
                clearAllFilters();
            });
        }
        
      
        function initAudioPlayer() {
        
            audioPlayer.volume = 0.7;
            updateVolumeDisplay();
            
            
            audioPlayer.addEventListener('timeupdate', updateProgress);
            audioPlayer.addEventListener('ended', playNext);
            audioPlayer.addEventListener('loadedmetadata', function() {
                totalTimeEl.textContent = formatTime(audioPlayer.duration);
            });
        }
        

        function filterMusic() {
            const musicCards = document.querySelectorAll('.music-card');
            let visibleCount = 0;
            
            musicCards.forEach(card => {
                const artist = card.dataset.artist;
                const album = card.dataset.album;
                const searchText = card.dataset.search;
                const title = card.dataset.title;
                
                let matches = true;
                
             
                if(activeFilters.artist !== 'all' && artist !== activeFilters.artist) {
                    matches = false;
                }
                
               
                if(activeFilters.album !== 'all' && album !== activeFilters.album) {
                    matches = false;
                }
                
                
                if(activeFilters.search !== '') {
                    if(!searchText.includes(activeFilters.search) && !title.includes(activeFilters.search)) {
                        matches = false;
                    }
                }
                
          
                if(matches) {
                    card.classList.remove('hidden');
                    card.style.opacity = '1';
                    card.style.transform = 'scale(1)';
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });
            
       
            updateMusicCount(visibleCount);
            updateFilterStatus(visibleCount);
            
          
            if(visibleCount === 0) {
                noMusicMessage.style.display = 'block';
            } else {
                noMusicMessage.style.display = 'none';
            }
        }
        
    
        function clearAllFilters() {
        
            document.querySelectorAll('#artistFilter .filter-btn').forEach(btn => {
                btn.classList.remove('active');
                if(btn.dataset.artist === 'all') btn.classList.add('active');
            });
            
           
            document.querySelectorAll('#albumFilter .filter-btn').forEach(btn => {
                btn.classList.remove('active');
                if(btn.dataset.album === 'all') btn.classList.add('active');
            });
            
          
            searchInput.value = '';
            
          
            activeFilters = {
                artist: 'all',
                album: 'all',
                search: ''
            };
            
         
            filterMusic();
        }
        
        
       function updateProgress() {
            if(!audioPlayer.duration) return;
            
            const percent = (audioPlayer.currentTime / audioPlayer.duration) * 100;
            progress.style.width = percent + '%';
            
            currentTimeEl.textContent = formatTime(audioPlayer.currentTime);
            totalTimeEl.textContent = formatTime(audioPlayer.duration);
        }

  
        function formatTime(seconds) {
            if(isNaN(seconds)) return "0:00";
            
            const mins = Math.floor(seconds / 60);
            const secs = Math.floor(seconds % 60);
            return `${mins}:${secs.toString().padStart(2, '0')}`;
        }

    
        function seekAudio(event) {
            if(!audioPlayer.duration) return;
            
            const rect = progressBar.getBoundingClientRect();
            const percent = (event.clientX - rect.left) / rect.width;
            audioPlayer.currentTime = percent * audioPlayer.duration;
        }

        // Change Volume
        function changeVolume(event) {
            const rect = volumeSlider.getBoundingClientRect();
            const percent = Math.max(0, Math.min(1, (event.clientX - rect.left) / rect.width));
            audioPlayer.volume = percent;
            updateVolumeDisplay();
          
            if(percent === 0) {
                volumeIcon.className = 'fas fa-volume-mute';
            } else if(percent < 0.5) {
                volumeIcon.className = 'fas fa-volume-down';
            } else {
                volumeIcon.className = 'fas fa-volume-up';
            }
        }

        
        function updateVolumeDisplay() {
            const volumePercent = audioPlayer.volume * 100;
            volumeProgress.style.width = volumePercent + '%';
        }

        function setupAudioErrorHandling() {
            audioPlayer.addEventListener('error', function(e) {
                console.error("Audio player error:", audioPlayer.error);
                
                let errorMsg = "Unknown audio error";
                switch(audioPlayer.error.code) {
                    case MediaError.MEDIA_ERR_ABORTED:
                        errorMsg = "Playback was aborted";
                        break;
                    case MediaError.MEDIA_ERR_NETWORK:
                        errorMsg = "Network error loading audio";
                        break;
                    case MediaError.MEDIA_ERR_DECODE:
                        errorMsg = "Audio could not be decoded";
                        break;
                    case MediaError.MEDIA_ERR_SRC_NOT_SUPPORTED:
                        errorMsg = "Audio format not supported";
                        break;
                }
                
                console.error("Audio Error Details:", errorMsg);
                alert("Audio Error: " + errorMsg);
            });
            
            audioPlayer.addEventListener('canplay', function() {
                console.log("✅ Audio can be played");
            });
            
            audioPlayer.addEventListener('stalled', function() {
                console.log("⚠️ Audio playback stalled");
            });
        }

      
        function checkFileExists(url, callback) {
            fetch(url, { method: 'HEAD' })
                .then(response => {
                    if(response.ok) {
                        callback(true);
                    } else {
                        callback(false);
                    }
                })
                .catch(() => {
                    callback(false);
                });
        }

        
        function tryAlternativePaths(originalPath, title, artist, album, thumb, cardElement) {
            console.log("🔍 Trying alternative paths for:", title);
            
            const fileName = originalPath.split('/').pop();
            const alternativePaths = [
                originalPath,
                './' + originalPath,
                originalPath.replace('./', ''),
                'audios/' + fileName,
                '../audios/' + fileName,
                '../../audios/' + fileName,
                '/' + fileName
            ];
            
            let pathIndex = 0;
            
            function tryNextPath() {
                if(pathIndex >= alternativePaths.length) {
                    console.log("❌ All paths failed");
                    alert("Could not find audio file. Please check if file exists.");
                    return;
                }
                
                const path = alternativePaths[pathIndex];
                console.log(`Trying path ${pathIndex + 1}: ${path}`);
                
                checkFileExists(path, function(exists) {
                    if(exists) {
                        console.log(`✅ Path works: ${path}`);
                        playAudio(path, title, artist, album, thumb, cardElement);
                    } else {
                        console.log(`❌ Path failed: ${path}`);
                        pathIndex++;
                        setTimeout(tryNextPath, 100);
                    }
                });
            }
            
            tryNextPath();
        }

  
        window.addEventListener('load', function() {
            initFilters();
            initAudioPlayer();
            setupAudioErrorHandling();
            updateMusicCount();
            
        
            const firstAudioCard = document.querySelector('.music-card');
            if(firstAudioCard) {
                console.log("🎵 First audio card found");
            } else {
                console.log("⚠️ No audio cards found");
            }
            
  
            console.log("🎵 Audio Player Initialized");
            console.log("📁 Audio Player Element:", audioPlayer);
            console.log("🎯 Total Songs:", document.querySelectorAll('.music-card').length);
        });


        document.addEventListener('keydown', function(e) {
            switch(e.key) {
                case ' ':
                    e.preventDefault();
                    togglePlay();
                    break;
                case 'ArrowRight':
                    if(e.ctrlKey) playNext();
                    break;
                case 'ArrowLeft':
                    if(e.ctrlKey) playPrev();
                    break;
                case '+':
                case '=':
                    if(e.ctrlKey) {
                        e.preventDefault();
                        audioPlayer.volume = Math.min(1, audioPlayer.volume + 0.1);
                        updateVolumeDisplay();
                    }
                    break;
                case '-':
                    if(e.ctrlKey) {
                        e.preventDefault();
                        audioPlayer.volume = Math.max(0, audioPlayer.volume - 0.1);
                        updateVolumeDisplay();
                    }
                    break;
                case 'm':
                case 'M':
                    if(e.ctrlKey) {
                        e.preventDefault();
                        audioPlayer.muted = !audioPlayer.muted;
                        volumeIcon.className = audioPlayer.muted ? 'fas fa-volume-mute' : 'fas fa-volume-up';
                    }
                    break;
            }
        });


        function playAudio(src, title, artist, album, thumb, cardElement) {
            console.log("🎵 Playing:", title);
            console.log("📁 File path:", src);
            console.log("🖼️ Thumbnail:", thumb);
            
            try {
             
                if(currentPlayingCard) {
                    currentPlayingCard.classList.remove('playing');
                }
               
                if(cardElement) {
                    cardElement.classList.add('playing');
                    currentPlayingCard = cardElement;
                    
                    buildMusicQueue(cardElement);
                }
                
               
                audioPlayer.src = src;
                
             
                currentAlbumCover.src = thumb;
                currentSongTitle.textContent = title;
                currentArtist.textContent = artist;
                currentAlbum.textContent = album;
                
                
                const playPromise = audioPlayer.play();
                
                if(playPromise !== undefined) {
                    playPromise
                        .then(() => {
                            console.log("✅ Audio playback started successfully");
                            playIcon.className = 'fas fa-pause';
                            playBtn.classList.add('playing');
                        })
                        .catch(error => {
                            console.error("❌ Audio play failed:", error);
                            console.log("Error name:", error.name);
                            console.log("Error message:", error.message);
                            
                            // Display user-friendly error message
                            if(error.name === 'NotSupportedError' || error.name === 'TypeError') {
                                alert("Audio format not supported or file not found. Please use MP3 format.");
                            } else if(error.name === 'NotAllowedError') {
                                alert("Please allow audio playback in your browser. Click the play button again.");
                            } else if(error.name === 'AbortError') {
                                alert("Audio playback was aborted.");
                            } else {
                                alert("Unable to play audio. Error: " + error.message);
                            }
                            
                            // Try alternative paths
                            tryAlternativePaths(src, title, artist, album, thumb, cardElement);
                        });
                }
                
                // Scroll to player smoothly
                setTimeout(() => {
                    document.querySelector('.player-section').scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'start' 
                    });
                }, 300);
                
            } catch(error) {
                console.error("Error in playAudio function:", error);
                alert("Error playing audio: " + error.message);
            }
        }

        // Enhanced Build Music Queue
        function buildMusicQueue(currentCard) {
            musicQueue = [];
            const visibleCards = Array.from(document.querySelectorAll('.music-card:not(.hidden)'));
            
            visibleCards.forEach((card, index) => {
                const title = card.querySelector('h4')?.textContent || '';
                const artist = card.querySelector('.music-artist')?.textContent || '';
                const album = card.querySelector('.music-album')?.textContent || '';
                const thumb = card.querySelector('img')?.src || '';
                
                // Get audio source from onclick attribute
                const playButton = card.querySelector('.music-actions button');
                let src = '';
                
                if(playButton) {
                    const onclickAttr = playButton.getAttribute('onclick') || '';
                    const match = onclickAttr.match(/playAudio\('([^']+)'/);
                    if(match) {
                        src = match[1];
                    }
                }
                
                // If not found from button, try from card's onclick
                if(!src) {
                    const cardOnclick = card.querySelector('.music-cover')?.getAttribute('onclick') || '';
                    const match = cardOnclick.match(/playAudio\('([^']+)'/);
                    if(match) {
                        src = match[1];
                    }
                }
                
                if(src) {
                    musicQueue.push({
                        src: src,
                        title: title,
                        artist: artist,
                        album: album,
                        thumb: thumb,
                        card: card
                    });
                    
                    if(card === currentCard) {
                        currentQueueIndex = musicQueue.length - 1;
                    }
                }
            });
            
            console.log(`🎯 Built queue with ${musicQueue.length} songs`);
            console.log('🎵 Queue:', musicQueue.map(t => t.title));
        }

        // Quick Test Function
        function testAudioPlayer() {
            console.log("🔧 Testing Audio Player...");
            console.log("Audio element exists:", !!audioPlayer);
            console.log("Audio src:", audioPlayer.src);
            console.log("Audio readyState:", audioPlayer.readyState);
            console.log("Audio networkState:", audioPlayer.networkState);
            console.log("Audio error:", audioPlayer.error);
            
       
            const testAudio = new Audio();
            testAudio.src = 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3';
            
            testAudio.addEventListener('canplaythrough', () => {
                console.log("✅ Test audio can play through");
                testAudio.play()
                    .then(() => console.log("✅ Test audio plays successfully"))
                    .catch(e => console.error("❌ Test audio play error:", e));
            });
            
            testAudio.addEventListener('error', (e) => {
                console.error("❌ Test audio error:", e);
            });
            
            // testAudio.load();
        }

        // Run test after 3 seconds
        // setTimeout(testAudioPlayer, 3000);

        // Instructions
        console.log("🎵 Music Player Ready!");
        console.log("Click on any song card to play music");
        console.log("Check Console for audio file status and errors");
    </script>
    </body>
</html>
<?php
include 'includes/footer.php';
?>