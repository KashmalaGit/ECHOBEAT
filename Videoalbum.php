<!DOCTYPE html>
<html lang="en">
<head>
    <?php
    include('includes/db.php');

    // Fetch videos with LIMIT for performance
    $sql = "SELECT * FROM videos WHERE status = 1 ORDER BY id DESC LIMIT 50";
    $videos = mysqli_query($conn, $sql);

    if(!$videos){
        die("Query failed: " . mysqli_error($conn));
    }

    // Get all unique actors/singers for filter
    $artist_sql = "SELECT DISTINCT artist FROM videos WHERE artist != '' AND status = 1 ORDER BY artist LIMIT 20";
    $artists_result = mysqli_query($conn, $artist_sql);
    $artists = [];
    while($artist_row = mysqli_fetch_assoc($artists_result)){
        $artists[] = $artist_row['artist'];
    }

    // Get all unique categories
    $category_sql = "SELECT DISTINCT category FROM videos WHERE category != '' AND status = 1 ORDER BY category LIMIT 20";
    $categories_result = mysqli_query($conn, $category_sql);
    $categories = [];
    while($cat_row = mysqli_fetch_assoc($categories_result)){
        $categories[] = $cat_row['category'];
    }
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video Upload & Playback | Sound Effects</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* RESET AND FIXES */
        * {
            margin: 0;
            padding: 0;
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
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
        }
        
        body {
            background: linear-gradient(135deg, var(--darker) 0%, var(--dark) 100%);
            color: var(--light);
            min-height: 100vh;
            /* padding-top: 200px; FIXED: Navbar height */
             padding-top: 70px !important; 
        margin: 0 !important; 
        }
     
        .container {
            max-width: 1400px;
            margin: 0 auto;
            /* padding: 20px; */
        }
        
        /* Fix for navbar overlap */
        .main-content {
            margin-top: 150px;
            padding-top: 0;
        }
        
        /* header {
            text-align: center;
            padding: 40px 20px; 
             border-bottom: 1px solid rgba(255, 255, 255, 0.1); 
             margin-bottom: 20px; 
            background: rgba(0, 0, 0, 0.3);
             border-radius: 15px; 
             margin-top: 20px; 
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
        
        /* FILTER SECTION STYLES */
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
        
        /* VIDEO PLAYER SECTION */
        .player-section {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .video-container {
            position: relative;
            width: 100%;
            background-color: #000;
            border-radius: 12px;
            overflow: hidden;
            aspect-ratio: 16/9;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }
        
        #videoPlayer {
            width: 100%;
            height: 100%;
            display: none;
        }
        
        .video-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: var(--gray);
            background: linear-gradient(45deg, rgba(15, 23, 42, 0.9), rgba(30, 41, 59, 0.9));
            text-align: center;
            padding: 40px;
        }
        
        .video-info {
            padding: 25px;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 12px;
            margin-top: 20px;
            border-left: 5px solid var(--primary);
            display: none;
        }
        
        .player-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            padding: 15px;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 10px;
        }
        
        .control-btn {
            padding: 10px 20px;
            background: var(--primary);
            border: none;
            border-radius: 8px;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        
        .control-btn:hover {
            background: var(--secondary);
            transform: translateY(-2px);
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 0.9rem;
        }
        
        /* VIDEO GRID SECTION */
        .videos-section {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .videos-section h2 {
            font-size: 1.8rem;
            color: var(--light);
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
        }
        
        .uploaded-videos-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }
        
        .video-card {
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
        
        .video-card.hidden {
            display: none;
        }
        
        .video-card.filtered-out {
            opacity: 0.3;
            transform: scale(0.95);
            pointer-events: none;
        }
        
        .video-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
            border-color: rgba(106, 147, 255, 0.5);
        }
        
        .video-card.playing {
            border-color: var(--accent);
            box-shadow: 0 0 0 2px var(--accent);
        }
        
        .video-thumbnail {
            position: relative;
            width: 100%;
            height: 180px;
            overflow: hidden;
            background: #000;
        }
        
        .video-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .video-card:hover .video-thumbnail img {
            transform: scale(1.1);
        }
        
        .video-thumbnail i {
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
        
        .video-card:hover .video-thumbnail i {
            transform: translate(-50%, -50%) scale(1.2);
            color: var(--accent);
        }
        
        .video-card-content {
            padding: 20px;
        }
        
        .video-card-content h4 {
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: var(--light);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .video-card-meta {
            display: flex;
            justify-content: space-between;
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 12px;
        }
        
        .video-card-category {
            display: inline-block;
            padding: 6px 12px;
            background: rgba(106, 147, 255, 0.2);
            color: var(--secondary);
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .no-videos-message {
            text-align: center;
            padding: 60px 20px;
            color: var(--gray);
            font-size: 1.2rem;
            grid-column: 1 / -1;
            display: none;
        }
        
        /* Loading Spinner */
        .loading-spinner {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 9999;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding-top: 70px;
            }
            
            .container {
                padding: 10px;
            }
            
            .filter-groups {
                flex-direction: column;
            }
            
            .filter-group {
                min-width: 100%;
            }
            
            .search-box {
                min-width: 100%;
            }
            
            .uploaded-videos-container {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
        }
        
        @media (max-width: 480px) {
            .uploaded-videos-container {
                grid-template-columns: 1fr;
            }
            
            .filter-buttons {
                justify-content: center;
            }
            
            header h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>

<body>
    
    <?php include 'includes/nav.php'; ?>
    
    <!-- Loading Spinner -->
    <div id="loading" class="loading-spinner">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
    
    <div class="main-content">
        <div class="container">
            <!-- <header>
                <div class="logo">
                    <i class="fas fa-play-circle logo-icon"></i>
                    <h1>Video Stream Pro</h1>
                </div>
                <p>Upload, manage and play your videos with immersive sound effects</p>
            </header> -->
            
            <!-- FILTER SECTION -->
            <section class="filter-section">
                <div class="filter-header">
                    <h2><i class="fas fa-filter"></i> Filter Videos</h2>
                    <div class="filter-controls">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchInput" placeholder="Search videos...">
                        </div>
                        <button class="clear-filters" id="clearFilters">
                            <i class="fas fa-times-circle"></i>
                            Clear Filters
                        </button>
                    </div>
                </div>
                
                <div class="filter-groups">
                    <!-- Artist/Singer Filter -->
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
                    
                    <!-- Category Filter -->
                    <div class="filter-group">
                        <h3><i class="fas fa-tag"></i> Filter by Category</h3>
                        <div class="filter-buttons" id="categoryFilter">
                            <button class="filter-btn active" data-category="all">All Categories</button>
                            <?php foreach($categories as $category): ?>
                            <button class="filter-btn" data-category="<?php echo htmlspecialchars($category); ?>">
                                <?php echo htmlspecialchars($category); ?>
                            </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                
                <div class="filter-stats">
                    <span>Showing: </span>
                    <span class="badge" id="videoCount">0</span>
                    <span id="filterStatus">videos</span>
                </div>
            </section>
            
            <!-- VIDEO PLAYER SECTION -->
            <section class="player-section">
                <div class="video-container">
                    <video id="videoPlayer" controls preload="none">
                        Your browser does not support HTML5 video.
                    </video>
                    
                    <div class="video-placeholder" id="videoPlaceholder">
                        <i class="fas fa-video"></i>
                        <p>Select a video to start playback</p>
                    </div>
                </div>
                
                <div class="video-info" id="videoInfo">
                    <h3 id="displayTitle">Video Title</h3>
                    <div class="video-details">
                        <div>
                            <i class="fas fa-user"></i>
                            <span id="displayArtist">Artist</span>
                        </div>
                        <div>
                            <i class="fas fa-tag"></i>
                            <span id="displayCategory">Category</span>
                        </div>
                    </div>
                </div>
                
                <div class="player-controls">
                    <div class="control-left">
                        <button class="control-btn play-btn" onclick="playPauseVideo()">
                            <i class="fas fa-play"></i>
                            Play
                        </button>
                        <button class="control-btn" onclick="stopVideo()">
                            <i class="fas fa-stop"></i>
                            Stop
                        </button>
                    </div>
                    <div class="control-right">
                        <button class="control-btn" onclick="muteVideo()">
                            <i class="fas fa-volume-up"></i>
                            Mute
                        </button>
                        <div class="volume-control">
                            <i class="fas fa-volume-down"></i>
                            <input type="range" min="0" max="1" step="0.1" value="1" 
                                   class="volume-slider" id="volumeSlider" onchange="changeVolume(this.value)">
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- VIDEO LIST SECTION -->
            <section class="videos-section">
                <h2><i class="fas fa-film"></i> Uploaded Videos</h2>
                
                <div class="uploaded-videos-container" id="videoGrid">
                    <?php 
                    if($videos && mysqli_num_rows($videos) > 0){ 
                        $videoIndex = 0;
                        while($v = mysqli_fetch_assoc($videos)){ 
                            $videoIndex++;
                            
                            // FIXED: Dynamic video and thumbnail paths
                            // Try different possible locations
                            $videoFile = $v['video_file'];
                            $thumbFile = $v['thumbnail'];
                            
                            // Define possible paths
                            $possibleVideoPaths = [
                                "../../videos/" . $videoFile,
                                "../videos/" . $videoFile,
                                "videos/" . $videoFile,
                                "../../../videos/" . $videoFile
                            ];
                            
                            $possibleThumbPaths = [
                                "../../thumbnails/" . $thumbFile,
                                "../thumbnails/" . $thumbFile,
                                "thumbnails/" . $thumbFile,
                                "../../../thumbnails/" . $thumbFile
                            ];
                            
                            // Find existing paths
                            $videoPath = "";
                            $thumbPath = "";
                            
                            foreach($possibleVideoPaths as $path) {
                                if(file_exists($path)) {
                                    $videoPath = $path;
                                    break;
                                }
                            }
                            
                            foreach($possibleThumbPaths as $path) {
                                if(file_exists($path)) {
                                    $thumbPath = $path;
                                    break;
                                }
                            }
                            
                            // If not found, use relative paths
                            if(empty($videoPath)) {
                                $videoPath = "../../videos/" . $videoFile;
                            }
                            if(empty($thumbPath)) {
                                $thumbPath = "../../thumbnails/" . $thumbFile;
                            }
                            
                            // Default thumbnail if not exists
                            $defaultThumb = "https://via.placeholder.com/300x180?text=Video+Thumbnail";
                    ?>
                    <div class="video-card" 
                         data-index="<?php echo $videoIndex; ?>"
                         data-artist="<?php echo htmlspecialchars($v['artist']); ?>"
                         data-category="<?php echo htmlspecialchars($v['category']); ?>"
                         data-title="<?php echo htmlspecialchars(strtolower($v['title'])); ?>"
                         data-search="<?php echo htmlspecialchars(strtolower($v['title'] . ' ' . $v['artist'] . ' ' . $v['category'])); ?>">
                        
                        <div class="video-thumbnail" 
                             onclick="playVideo(
                                '<?php echo $videoPath; ?>',
                                '<?php echo addslashes($v['title']); ?>',
                                '<?php echo addslashes($v['artist']); ?>',
                                '<?php echo addslashes($v['category']); ?>',
                                '<?php echo $thumbPath; ?>',
                                this.closest('.video-card')
                             )">
                            <img src="<?php echo $thumbPath; ?>" 
                                 alt="<?php echo htmlspecialchars($v['title']); ?>"
                                 onerror="this.src='<?php echo $defaultThumb; ?>'">
                            <i class="fas fa-play-circle"></i>
                        </div>
                        
                        <div class="video-card-content">
                            <h4><?php echo htmlspecialchars($v['title']); ?></h4>
                            <div class="video-card-meta">
                                <span class="video-artist"><?php echo htmlspecialchars($v['artist']); ?></span>
                                <span class="video-card-category video-category">
                                    <?php echo htmlspecialchars($v['category']); ?>
                                </span>
                            </div>
                            <div class="video-actions">
                                <button class="control-btn btn-sm" onclick="playVideo(
                                    '<?php echo $videoPath; ?>',
                                    '<?php echo addslashes($v['title']); ?>',
                                    '<?php echo addslashes($v['artist']); ?>',
                                    '<?php echo addslashes($v['category']); ?>',
                                    '<?php echo $thumbPath; ?>',
                                    this.closest('.video-card')
                                )">
                                    <i class="fas fa-play"></i> Play
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php 
                        } // end while
                    } else { 
                    ?>
                    <div class="no-videos-message" id="noVideosMessage">
                        <i class="fas fa-video-slash"></i>
                        <p>No videos uploaded yet</p>
                    </div>
                    <?php 
                    } // end if
                    ?>
                </div>
            </section>
        </div>
    </div>

    <script>
        // Video Player Variables
        const videoPlayer = document.getElementById('videoPlayer');
        const videoPlaceholder = document.getElementById('videoPlaceholder');
        const videoInfo = document.getElementById('videoInfo');
        const displayTitle = document.getElementById('displayTitle');
        const displayArtist = document.getElementById('displayArtist');
        const displayCategory = document.getElementById('displayCategory');
        const volumeSlider = document.getElementById('volumeSlider');
        const searchInput = document.getElementById('searchInput');
        const clearFiltersBtn = document.getElementById('clearFilters');
        const videoGrid = document.getElementById('videoGrid');
        const noVideosMessage = document.getElementById('noVideosMessage');
        const videoCountBadge = document.getElementById('videoCount');
        const filterStatus = document.getElementById('filterStatus');
        const loadingSpinner = document.getElementById('loading');
        
        let currentPlayingCard = null;
        let activeFilters = {
            artist: 'all',
            category: 'all',
            search: ''
        };
        
        // Show loading spinner
        function showLoading() {
            if(loadingSpinner) loadingSpinner.style.display = 'block';
        }
        
        // Hide loading spinner
        function hideLoading() {
            if(loadingSpinner) loadingSpinner.style.display = 'none';
        }
        
        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            showLoading();
            setTimeout(() => {
                initFilters();
                updateVideoCount();
                hideLoading();
            }, 500);
        });
        
        // Initialize Filters
        function initFilters() {
            // Artist filter buttons
            document.querySelectorAll('#artistFilter .filter-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    // Remove active class from all artist buttons
                    document.querySelectorAll('#artistFilter .filter-btn').forEach(b => {
                        b.classList.remove('active');
                    });
                    // Add active to clicked button
                    this.classList.add('active');
                    activeFilters.artist = this.dataset.artist;
                    filterVideos();
                });
            });
            
            // Category filter buttons
            document.querySelectorAll('#categoryFilter .filter-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    // Remove active class from all category buttons
                    document.querySelectorAll('#categoryFilter .filter-btn').forEach(b => {
                        b.classList.remove('active');
                    });
                    // Add active to clicked button
                    this.classList.add('active');
                    activeFilters.category = this.dataset.category;
                    filterVideos();
                });
            });
            
            // Search input
            searchInput.addEventListener('input', function() {
                activeFilters.search = this.value.toLowerCase().trim();
                filterVideos();
            });
            
            // Clear filters button
            clearFiltersBtn.addEventListener('click', function() {
                clearAllFilters();
            });
        }
        
        // Filter Videos
        function filterVideos() {
            const videoCards = document.querySelectorAll('.video-card');
            let visibleCount = 0;
            
            videoCards.forEach(card => {
                const artist = card.dataset.artist;
                const category = card.dataset.category;
                const searchText = card.dataset.search;
                const title = card.dataset.title;
                
                let matches = true;
                
                // Artist filter
                if(activeFilters.artist !== 'all' && artist !== activeFilters.artist) {
                    matches = false;
                }
                
                // Category filter
                if(activeFilters.category !== 'all' && category !== activeFilters.category) {
                    matches = false;
                }
                
                // Search filter
                if(activeFilters.search !== '') {
                    if(!searchText.includes(activeFilters.search) && !title.includes(activeFilters.search)) {
                        matches = false;
                    }
                }
                
                // Show/hide card
                if(matches) {
                    card.classList.remove('hidden');
                    card.style.opacity = '1';
                    card.style.transform = 'scale(1)';
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });
            
            // Update UI
            updateVideoCount(visibleCount);
            updateFilterStatus(visibleCount);
            
            // Show/hide no videos message
            if(visibleCount === 0) {
                noVideosMessage.style.display = 'block';
            } else {
                noVideosMessage.style.display = 'none';
            }
        }
        
        // Clear All Filters
        function clearAllFilters() {
            // Reset artist filter
            document.querySelectorAll('#artistFilter .filter-btn').forEach(btn => {
                btn.classList.remove('active');
                if(btn.dataset.artist === 'all') btn.classList.add('active');
            });
            
            // Reset category filter
            document.querySelectorAll('#categoryFilter .filter-btn').forEach(btn => {
                btn.classList.remove('active');
                if(btn.dataset.category === 'all') btn.classList.add('active');
            });
            
            // Reset search
            searchInput.value = '';
            
            // Reset active filters
            activeFilters = {
                artist: 'all',
                category: 'all',
                search: ''
            };
            
            // Re-filter
            filterVideos();
        }
        
        // Update Video Count
        function updateVideoCount(count = null) {
            const totalVideos = document.querySelectorAll('.video-card').length;
            
            if(count === null) {
                count = totalVideos;
            }
            
            videoCountBadge.textContent = count;
            
            // Update filter status text
            let statusText = 'videos';
            if(count === 1) statusText = 'video';
            
            if(count < totalVideos) {
                statusText += ` (${totalVideos - count} hidden)`;
            }
            
            filterStatus.textContent = statusText;
        }
        
        // Play Video Function
        function playVideo(src, title, artist, category, thumb, cardElement) {
            showLoading();
            
            setTimeout(() => {
                try {
                    // Remove playing class from previous card
                    if(currentPlayingCard) {
                        currentPlayingCard.classList.remove('playing');
                    }
                    
                    // Add playing class to current card
                    if(cardElement) {
                        cardElement.classList.add('playing');
                        currentPlayingCard = cardElement;
                    }
                    
                    // Set video source
                    videoPlayer.src = src;
                    
                    // Show video player and hide placeholder
                    videoPlayer.style.display = 'block';
                    videoPlaceholder.style.display = 'none';
                    
                    // Update video info
                    displayTitle.textContent = title;
                    displayArtist.textContent = artist;
                    displayCategory.textContent = category;
                    videoInfo.style.display = 'block';
                    
                    // Play the video
                    videoPlayer.play().catch(error => {
                        console.error("Video play failed:", error);
                        alert("Unable to play video. Please check the video file format.");
                    });
                    
                    // Update play button text
                    const playBtn = document.querySelector('.play-btn i');
                    if(playBtn) playBtn.className = 'fas fa-pause';
                    
                    // Scroll to video player smoothly
                    setTimeout(() => {
                        document.querySelector('.player-section').scrollIntoView({ 
                            behavior: 'smooth', 
                            block: 'start' 
                        });
                    }, 300);
                    
                } catch(error) {
                    console.error("Error playing video:", error);
                    alert("Error playing video. Please check console for details.");
                } finally {
                    hideLoading();
                }
            }, 300);
        }
        
        // Play/Pause Video
        function playPauseVideo() {
            const playBtn = document.querySelector('.play-btn i');
            
            if(videoPlayer.paused) {
                if(videoPlayer.src) {
                    videoPlayer.play();
                    playBtn.className = 'fas fa-pause';
                } else {
                    alert("Please select a video first");
                }
            } else {
                videoPlayer.pause();
                playBtn.className = 'fas fa-play';
            }
        }
        
        // Stop Video
        function stopVideo() {
            videoPlayer.pause();
            videoPlayer.currentTime = 0;
            const playBtn = document.querySelector('.play-btn i');
            if(playBtn) playBtn.className = 'fas fa-play';
            
            // Remove playing class from card
            if(currentPlayingCard) {
                currentPlayingCard.classList.remove('playing');
            }
        }
        
        // Mute/Unmute Video
        function muteVideo() {
            videoPlayer.muted = !videoPlayer.muted;
            const muteBtn = document.querySelector('.control-btn:nth-child(3) i');
            if(muteBtn) {
                muteBtn.className = videoPlayer.muted ? 'fas fa-volume-mute' : 'fas fa-volume-up';
            }
        }
        
        // Change Volume
        function changeVolume(value) {
            videoPlayer.volume = value;
            const volumeIcon = document.querySelector('.volume-control i');
            
            if(volumeIcon) {
                if(value == 0) {
                    volumeIcon.className = 'fas fa-volume-mute';
                } else if(value < 0.5) {
                    volumeIcon.className = 'fas fa-volume-down';
                } else {
                    volumeIcon.className = 'fas fa-volume-up';
                }
            }
        }
        
        // Auto update play button when video ends
        videoPlayer.addEventListener('ended', function() {
            const playBtn = document.querySelector('.play-btn i');
            if(playBtn) playBtn.className = 'fas fa-play';
        });
        
        // Handle video errors
        videoPlayer.addEventListener('error', function(e) {
            console.error("Video error:", e);
            alert("Error loading video. Please check if the video file exists.");
            videoPlayer.style.display = 'none';
            videoPlaceholder.style.display = 'flex';
            hideLoading();
        });
        
        // Video loaded successfully
        videoPlayer.addEventListener('loadeddata', function() {
            hideLoading();
        });
    </script>
    
    <?php include('includes/footer.php'); ?>
</body>
</html>