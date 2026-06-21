# YouTube Video Slider for Elementor

Lightweight, install-and-go Elementor widget for a YouTube video card slider — works with **Elementor Free** (no Pro needed).

## Install

1. WordPress Admin → Plugins → Add New → Upload Plugin
2. Choose `youtube-video-slider.zip` → Install Now → Activate
3. Edit any page with Elementor → search widget panel for **"YouTube Video Slider"** → drag it onto the page

## How to use

1. **Content tab → Videos**: Add as many video items as you want. For each one, paste the full YouTube URL (any format — youtube.com/watch?v=, youtu.be/, embed links all work). Thumbnail is fetched automatically.
2. Fill in **Title**, **Channel/Brand Name**, and toggle **Star Rating** if you want it shown.
3. **Content tab → Card Fields**: turn Title / Channel / Channel Icon / Watch Link on or off, and choose whether clicking play opens a popup (lightbox) or a new YouTube tab.
4. **Content tab → Layout & Slider Settings**: set how many cards show per row on Desktop / Tablet / Mobile (use the responsive icons next to "Slides Per View" to switch device), arrows, dots, autoplay, loop.
5. **Style tab**: full color/typography control for Card, Title, Channel, Rating, Play Button, Watch Link, Arrows, and Dots.

## Notes

- Thumbnails use YouTube's official thumbnail CDN (`i.ytimg.com`) with automatic fallback (hqdefault → sddefault → mqdefault → default) so a thumbnail always shows even for older/unlisted videos.
- The slider uses Swiper.js (bundled — no external CDN dependency), so it works even on restricted-network hosting.
- Fully responsive out of the box: Desktop 3 cards / Tablet 2 cards / Mobile 1 card by default — all adjustable.
- Bengali text fully supported in all text fields (title, channel name, link text).

## File structure

```
youtube-video-slider/
├── youtube-video-slider.php       (main plugin file)
├── includes/
│   └── class-ytvs-widget.php      (Elementor widget — Content + Style controls)
├── assets/
│   ├── css/frontend.css
│   ├── js/frontend.js
│   └── lib/
│       ├── swiper-bundle.min.js
│       └── swiper-bundle.min.css
└── readme.md
```
