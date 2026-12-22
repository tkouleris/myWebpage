<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kivotos | Thodoris Kouleris - Software Engineer</title>
    <meta name="description" content="Kivotos is an ark for your retro games: a lightweight Linux emulator frontend built with Tauri 2, Vue 3 and Rust.">
    <link rel="stylesheet" href="{{asset('v3/css/style.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <style>
        .kivotos-hero {
            display: flex;
            align-items: center;
            gap: 24px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .kivotos-hero img {
            width: 140px;
            height: 140px;
        }
        .kivotos-hero h1 {
            margin: 0;
        }
        .kivotos-hero p {
            margin: 6px 0 0 0;
        }
        .kivotos-tags {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 10px;
        }
        .kivotos-tags span {
            font-size: 0.8rem;
            padding: 2px 12px;
            border-radius: 50px;
            border: 1px solid var(--accent);
        }
        .kivotos-links {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }
        .info-block ul {
            margin: 0;
            padding-left: 1.2rem;
        }
        .info-block pre {
            background: var(--navbar-bg);
            padding: 1rem;
            border-radius: 8px;
            overflow-x: auto;
            font-size: 0.9rem;
            line-height: 1.5;
        }
        .info-block code {
            font-family: Consolas, 'Courier New', monospace;
        }
        .info-block a:not(.btn) {
            color: var(--accent);
        }
    </style>
</head>
<body>
@include('v3.partials.menu')

<main>
    <div class="kivotos-hero">
        <img src="{{asset('img/portfolio/kivotos.svg')}}" alt="Kivotos logo">
        <div>
            <h1>Kivotos</h1>
            <p>An ark for your retro games: a lightweight emulator frontend for Linux.</p>
            <div class="kivotos-tags">
                <span>Tauri 2</span>
                <span>Vue 3</span>
                <span>Rust</span>
                <span>Linux</span>
                <span>GPL-3.0</span>
            </div>
        </div>
    </div>

    <div class="kivotos-links">
        <a class="btn" href="{{route('demo.kivotos.download.deb')}}"><i class="fas fa-download"></i> Download .deb</a>
        <a class="btn" href="https://github.com/tkouleris/kivotos" target="_blank"><i class="fab fa-github"></i> View on GitHub</a>
    </div>

    <div class="row">
        <div class="col">
            <p>Kivotos (Κιβωτός, Greek for "ark") keeps your retro game collection in one place. Group your games by
                console, give each group an emulator command, and launch them with their boxart, cart images and PDF
                manuals at hand. It works with mouse, keyboard or a game controller.</p>
        </div>
    </div>

    <h2>Features</h2>
    <div class="row">
        <div class="col">
            <div class="info-block">
                <h4><i class="fas fa-gamepad"></i> Groups &amp; emulators</h4>
                <p>One group per console, each with its own emulator command. <code>{rom}</code> marks where the ROM
                    path goes, and the command runs without a shell.</p>
            </div>
            <div class="info-block">
                <h4><i class="fas fa-images"></i> Boxart, carts &amp; manuals</h4>
                <p>Every game can have boxart, a cart image and a PDF manual, copied into Kivotos's own folder.
                    Boxart can be portrait or landscape per group.</p>
            </div>
        </div>
        <div class="col">
            <div class="info-block">
                <h4><i class="fas fa-magnifying-glass"></i> Browse &amp; search</h4>
                <p>A detail panel, search across all groups, and sorting by name, last played or most played.</p>
            </div>
            <div class="info-block">
                <h4><i class="fas fa-keyboard"></i> Controller ready</h4>
                <p>Keyboard shortcuts and game controller support. Play count and last-played time are recorded when
                    the emulator exits.</p>
            </div>
        </div>
    </div>

    <h2 id="download">Download</h2>
    <div class="info-block">
        <h4><i class="fab fa-ubuntu"></i> Debian / Ubuntu package</h4>
        <p>Version 0.1.0 for 64-bit (amd64) Debian, Ubuntu and their derivatives. About 4 MB.</p>
        <a class="btn" href="{{route('demo.kivotos.download.deb')}}" style="margin-top: 0;"><i class="fas fa-download"></i> Kivotos_0.1.0_amd64.deb</a>
        <p>Install it with apt, which also pulls in its dependencies (WebKitGTK 4.1, GTK 3, libudev):</p>
        <pre><code>sudo apt install ./Kivotos_0.1.0_amd64.deb</code></pre>
    </div>

    <h2>Build from source</h2>
    <div class="info-block">
        <h4><i class="fab fa-linux"></i> Requirements</h4>
        <p>Ubuntu or another Linux distribution with WebKitGTK 4.1. To build it you also need Node.js, Rust and the
            <a href="https://tauri.app/start/prerequisites/#linux" target="_blank">Tauri system dependencies</a>:</p>
        <pre><code>sudo apt install libwebkit2gtk-4.1-dev build-essential curl wget file \
  libxdo-dev libssl-dev libayatana-appindicator3-dev librsvg2-dev libudev-dev</code></pre>
    </div>
    <div class="info-block">
        <h4><i class="fas fa-hammer"></i> Run &amp; build</h4>
        <pre><code>npm install
npm run tauri dev      # development
npm run tauri build    # packages</code></pre>
        <p>The packages are written to <code>src-tauri/target/release/bundle/</code>:</p>
        <ul>
            <li><b>.deb</b>: install with <code>sudo apt install ./Kivotos_&lt;version&gt;_amd64.deb</code></li>
            <li><b>AppImage</b>: <code>chmod +x</code> it and run it. It needs FUSE 2 (<code>libfuse2t64</code> on
                Ubuntu); without FUSE, run it with <code>APPIMAGE_EXTRACT_AND_RUN=1</code>.</li>
        </ul>
    </div>
    <div class="info-block">
        <h4><i class="fas fa-database"></i> Where data is kept</h4>
        <ul>
            <li>Library database: <code>~/.local/share/kivotos/kivotos.db</code></li>
            <li>Copied images and manuals: <code>~/.local/share/kivotos/media/</code></li>
        </ul>
        <p style="margin-bottom: 0;">ROM files are never copied, moved or deleted.</p>
    </div>
</main>

@include('v3.partials.footer')

<script src="{{asset('v3/js/script.js')}}"></script>
</body>
</html>
