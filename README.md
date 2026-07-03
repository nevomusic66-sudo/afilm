# AFILMS - Anime Streaming Platform

🎬 Full-stack anime streaming website with admin panel, user interface, and video player.

## Features

✨ **User Panel (index.html)**
- Responsive anime grid with posters
- Genre filter tabs
- Search functionality
- Auto-rotating carousel banner
- Episode badges
- Dark theme with orange accent (#FF6B00)

🎮 **Video Player (player.html)**
- Support for multiple video hosting services (Mover.uz, DoodStream, Mixdrop, YouTube, MP4)
- Episode list with navigation
- Ad system (video overlay, sidebar banners)
- Fullscreen support
- Responsive design

⚙️ **Admin Panel (admin.html)**
- Film management (add/edit/delete)
- Episode management per film
- Ad banner management
- Statistics dashboard
- Social media settings
- Image gallery

## Technology Stack

- **Frontend:** HTML5, CSS3, JavaScript (ES6+)
- **Backend:** PHP 7+
- **Database:** MySQL
- **Hosting:** InfinityFree (sql306.infinityfree.com)

## Setup Instructions

### 1. Database Setup

1. Go to phpMyAdmin at your hosting provider
2. Create a new database (or use existing)
3. Import `api/setup.sql`
4. Update credentials in `api/db.php`

### 2. File Structure

```
afilm/
├── index.html           # User home page
├── player.html          # Video player
├── admin.html           # Admin dashboard
├── .htaccess            # URL rewriting
├── api/
│   ├── index.php        # Main API router
│   ├── db.php           # Database config
│   └── setup.sql        # Database schema
└── uploads/             # User uploads (posters, ads)
```

### 3. Configuration

**api/db.php**
```php
define('DB_HOST', 'your-host');
define('DB_USER', 'your-user');
define('DB_PASS', 'your-password');
define('DB_NAME', 'your-database');
```

### 4. Admin Login

- Username: `admin`
- Password: `admin123`

## API Endpoints

### Movies
- `GET /api/movies` - List all movies
- `GET /api/movies/{id}` - Get movie details
- `POST /api/movies` - Add movie (admin)
- `PUT /api/movies/{id}` - Edit movie (admin)
- `DELETE /api/movies/{id}` - Delete movie (admin)

### Episodes
- `POST /api/movies/{id}/episodes` - Add episode (admin)
- `PUT /api/movies/{id}/episodes/{epId}` - Edit episode (admin)
- `DELETE /api/movies/{id}/episodes/{epId}` - Delete episode (admin)

### Ads
- `GET /api/ads` - List all ads
- `POST /api/ads` - Add ad (admin)
- `PUT /api/ads/{id}` - Edit ad (admin)
- `DELETE /api/ads/{id}` - Delete ad (admin)

### Authentication
- `POST /api/login` - Admin login

### Streaming
- `POST /api/token/{movieId}` - Get video token
- `GET /api/stream/{token}` - Get video URL

### Photos
- `POST /api/photos` - Upload photo (admin)
- `GET /api/photos/list` - List photos
- `GET /api/photos/{filename}` - Serve photo

### Settings
- `GET /api/settings` - Get settings
- `POST /api/settings` - Save settings (admin)

## Video Hosting Support

- **Mover.uz**: Uzbek video hosting
- **DoodStream**: Global video hosting
- **Mixdrop**: File sharing service
- **YouTube**: YouTube embeds
- **MP4**: Direct MP4 files

## Color Scheme

- Primary Accent: `#FF6B00` (Orange)
- Dark Background: `#0a0a0c`
- Surface: `#14141a`
- Text: `#f0f0f0`
- Muted: `#6b6b75`

## Browser Support

- Chrome/Chromium 90+
- Firefox 88+
- Safari 14+
- Edge 90+

## License

Copyright © 2026 afilms. All rights reserved.

## Support

For issues or questions, contact the administrator.
