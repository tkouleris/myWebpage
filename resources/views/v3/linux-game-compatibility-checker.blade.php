<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Linux Game Compatibility Checker | Thodoris Kouleris - Software Engineer</title>
    <meta name="description" content="Linux Game Compatibility Checker answers one question: can this game run on my Linux system? A local hardware and graphics-stack scan, Proton, ProtonDB and anti-cheat evidence, and honest, explained results. No account, no telemetry.">
    <link rel="stylesheet" href="{{asset('v3/css/style.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <style>
        .project-hero {
            display: flex;
            align-items: center;
            gap: 24px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .project-hero img {
            width: 140px;
            height: 140px;
        }
        .project-hero h1 {
            margin: 0;
        }
        .project-hero p {
            margin: 6px 0 0 0;
        }
        .project-tags {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 10px;
        }
        .project-tags span {
            font-size: 0.8rem;
            padding: 2px 12px;
            border-radius: 50px;
            border: 1px solid var(--accent);
        }
        .project-links {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }
        .info-block ul, .info-block ol {
            margin: 0;
            padding-left: 1.2rem;
        }
        .info-block li {
            margin-bottom: 4px;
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
        .info-block a {
            color: var(--accent);
        }
        .disclaimer {
            font-size: 0.85rem;
            opacity: 0.8;
        }
    </style>
</head>
<body>
@include('v3.partials.menu')

<main>
    <div class="project-hero">
        <img src="{{asset('img/portfolio/linuxgcc.svg')}}" alt="Linux Game Compatibility Checker logo">
        <div>
            <h1>Linux Game Compatibility Checker</h1>
            <p>Can this game run on my Linux system, with my hardware and my current setup?</p>
            <div class="project-tags">
                <span>Tauri 2</span>
                <span>React 19</span>
                <span>Rust</span>
                <span>SQLite</span>
                <span>Linux</span>
                <span>GPL-3.0</span>
            </div>
        </div>
    </div>

    <div class="project-links">
        <a class="btn" href="https://github.com/tkouleris/linux-game-compatibility-checker" target="_blank"><i class="fab fa-github"></i> View on GitHub</a>
    </div>

    <div class="row">
        <div class="col">
            <p>Linux Game Compatibility Checker (LinuxGCC) is an open-source desktop app for Linux. It scans your
                hardware and graphics stack, looks up the game you pick, and tells you whether it is likely to run,
                and why. Verified facts, community reports, estimates and unknowns are always kept apart, and
                anything it cannot find out is shown as <b>Unknown</b> instead of being guessed.</p>
            <p>The scan runs locally and needs no root. There is no account and no telemetry.</p>
        </div>
    </div>

    <h2>Features</h2>
    <div class="row">
        <div class="col">
            <div class="info-block">
                <h4><i class="fas fa-microchip"></i> Local system scan</h4>
                <p>CPU, memory, storage, GPUs and drivers, Vulkan, OpenGL, 32-bit libraries, Steam, Proton and Wine,
                    detected without root. The 10 most recent scans are kept, and the app warns you when your kernel,
                    distribution or GPU driver has changed since the last one.</p>
            </div>
            <div class="info-block">
                <h4><i class="fab fa-linux"></i> Linux compatibility</h4>
                <p>Native Linux builds, ProtonDB community ratings, Valve's Steam Deck and SteamOS testing, anti-cheat
                    status from Are We Anti-Cheat Yet, and checks against your graphics stack. When sources disagree,
                    the conflict is shown rather than hidden.</p>
            </div>
        </div>
        <div class="col">
            <div class="info-block">
                <h4><i class="fas fa-gauge-high"></i> Hardware check</h4>
                <p>Every component is compared with the game's minimum and recommended requirements. CPU and GPU
                    model names are matched against a curated performance table, with a tolerance for its
                    imprecision.</p>
            </div>
            <div class="info-block">
                <h4><i class="fas fa-book"></i> My Library</h4>
                <p>Lists your installed Steam games and evaluates them in batches. Games from Heroic Games Launcher
                    (Epic, GOG, Amazon) are matched to their Steam entry and evaluated with its data.</p>
            </div>
        </div>
    </div>

    <h2>How a result is decided</h2>
    <div class="info-block">
        <h4><i class="fas fa-scale-balanced"></i> One overall result, with a confidence level</h4>
        <p>The hardware and Linux results are combined, and the first rule that matches wins:</p>
        <ol>
            <li>Anti-cheat blocks Linux: <b>Not currently supported</b>.</li>
            <li>Linux reports say broken or partial, or the graphics stack check fails: <b>Linux compatibility problem</b>.</li>
            <li>A component is below the minimum: <b>Hardware may be insufficient</b>.</li>
            <li>The Linux or hardware result is unknown: <b>Insufficient data</b>.</li>
            <li>It works with tweaks, or there is a graphics warning: <b>Playable with tweaks</b>.</li>
            <li>Otherwise: <b>Likely playable</b>.</li>
        </ol>
        <p style="margin-bottom: 0;">The confidence is never higher than that of the weakest result it is built
            from. Fewer than 5 community reports only ever gives low confidence.</p>
    </div>

    <h2>Privacy</h2>
    <div class="info-block">
        <h4><i class="fas fa-user-shield"></i> Your data stays on your machine</h4>
        <ul>
            <li>Scans, cached game data and settings are kept in a local SQLite database:
                <code>~/.local/share/dev.linuxgcc.app/linuxgcc.db</code>.</li>
            <li>Steam, Heroic, Lutris and Bottles folders are read only after you allow it, and you can withdraw
                that in Settings.</li>
            <li>Requests to Steam and ProtonDB send only the search text or the game's ID, and are rate-limited
                and cached.</li>
            <li>Serial numbers are never read, and your username is hidden from paths shown in the app.</li>
        </ul>
    </div>

    <h2>Build from source</h2>
    <div class="info-block">
        <h4><i class="fab fa-ubuntu"></i> Requirements</h4>
        <p>You need Rust (via <a href="https://rustup.rs" target="_blank">rustup</a>), Node.js LTS and the
            <a href="https://v2.tauri.app/start/prerequisites/" target="_blank">Tauri system dependencies</a>.
            On Debian or Ubuntu:</p>
        <pre><code>sudo apt update
sudo apt install libwebkit2gtk-4.1-dev build-essential curl wget file \
  libxdo-dev libssl-dev libayatana-appindicator3-dev librsvg2-dev</code></pre>
        <p style="margin-bottom: 0;">Fedora and Arch commands are in the
            <a href="https://github.com/tkouleris/linux-game-compatibility-checker/blob/HEAD/docs/installation.md" target="_blank">installation guide</a>.</p>
    </div>
    <div class="info-block">
        <h4><i class="fas fa-hammer"></i> Run &amp; build</h4>
        <pre><code>npm install
npm run tauri dev      # run with hot reload
npm run tauri build    # .deb, .rpm and AppImage packages</code></pre>
        <p>The packages are written to <code>src-tauri/target/release/bundle/</code>. The file names contain
            spaces, so quote them:</p>
        <ul>
            <li><b>.deb</b>: <code>sudo apt install "./Linux Game Compatibility Checker_0.1.0_amd64.deb"</code></li>
            <li><b>.rpm</b>: <code>sudo dnf install "./Linux Game Compatibility Checker-0.1.0-1.x86_64.rpm"</code></li>
            <li><b>AppImage</b>: <code>chmod +x</code> it and run it. It needs FUSE 2.</li>
        </ul>
        <p style="margin-bottom: 0;">Optional: install the Vulkan loader and <code>glxinfo</code>
            (<code>libvulkan1</code> and <code>mesa-utils</code> on Ubuntu) to see Vulkan and OpenGL details.</p>
    </div>

    <p class="disclaimer">This project is not affiliated with or endorsed by Valve Corporation. Steam and the Steam
        logo are trademarks of Valve Corporation.</p>
</main>

@include('v3.partials.footer')

<script src="{{asset('v3/js/script.js')}}"></script>
</body>
</html>
