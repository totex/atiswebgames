<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $game->title }}</title>
    <style>
      .back-to-home {
        position: fixed;
        top: 16px;
        left: 16px;
        z-index: 1000;
        padding: 8px 12px;
        border: 1px solid rgba(255, 255, 255, 0.35);
        border-radius: 8px;
        background: rgba(0, 0, 0, 0.75);
        color: #fff;
        font: 600 14px/1.2 system-ui, sans-serif;
        text-decoration: none;
      }

      .back-to-home:hover,
      .back-to-home:focus-visible {
        border-color: #fff;
        background: rgba(0, 0, 0, 0.9);
      }

      .development-warning {
        position: fixed;
        top: 16px;
        right: 16px;
        z-index: 1000;
        max-width: 420px;
        padding: 10px 14px;
        border: 1px solid #f6c85f;
        border-radius: 8px;
        background: rgba(74, 52, 8, 0.92);
        color: #fff7d6;
        font: 600 14px/1.4 system-ui, sans-serif;
      }

      @media (max-width: 720px) {
        .development-warning {
          top: 64px;
          left: 16px;
          right: 16px;
          max-width: none;
          text-align: center;
        }
      }
    </style>
  </head>
  <body>
    <a class="back-to-home" href="{{ route('welcome') }}">Back to home</a>
    @if ($game->slug === 'minesweeper')
      <div class="development-warning" role="alert">
        Warning: Minesweeper is not finished yet and is still under development.
      </div>
    @endif
    <canvas id="gameCanvas"></canvas>
    @vite(['resources/games/' . $game->slug . '/game.ts'])
  </body>
</html>