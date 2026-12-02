<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cloudy Memory Match - PSAJ RPL</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .perspective { perspective: 1000px; }
        .card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            transition: transform 0.5s;
            transform-style: preserve-3d;
            cursor: pointer;
        }
        .card.flipped .card-inner { transform: rotateY(180deg); }
        .card-front, .card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 0 #0284c7, 0 8px 15px rgba(0, 0, 0, 0.12);
        }
        .card-front {
            background: linear-gradient(180deg, #38bdf8 0%, #0ea5e9 100%);
            border: 3px solid #bae6fd;
        }
        .card-back {
            background-color: #ffffff;
            transform: rotateY(180deg);
            border: 3px solid #38bdf8;
            box-shadow: 0 5px 0 #cbd5e1;
        }
        .card.matched .card-back {
            background-color: #dcfce7;
            border-color: #22c55e;
            box-shadow: 0 5px 0 #16a34a;
        }
        .btn-game {
            box-shadow: 0 4px 0 rgba(0, 0, 0, 0.16);
            transition: all 0.1s;
        }
        .btn-game:active {
            transform: translateY(3px);
            box-shadow: 0 1px 0 rgba(0, 0, 0, 0.16);
        }
    </style>
</head>
<body class="bg-gradient-to-b from-sky-200 via-sky-100 to-emerald-100 min-h-screen font-sans text-slate-700">

    <!-- Navbar -->
    <nav class="bg-white/85 backdrop-blur-md shadow-sm px-6 py-3.5 flex justify-between items-center sticky top-0 z-20 border-b-2 border-sky-200">
        <div class="flex items-center gap-2.5">
            <span class="text-3xl">☁️</span>
            <div>
                <h1 class="text-lg font-extrabold text-sky-600 leading-tight">Cloudy Memory Match</h1>
                <p class="text-[11px] text-slate-400 font-semibold">PSAJ RPL • Game Mencocokkan Gambar</p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <span class="bg-sky-100 text-sky-700 text-xs font-bold px-3 py-1.5 rounded-full border border-sky-200">
                Pemain: <b id="nav-player-name">{{ $playerName ?? 'Belum Masuk' }}</b>
            </span>
            <button type="button" onclick="openNameModal()" class="btn-game bg-sky-500 hover:bg-sky-600 text-white text-xs font-bold px-3.5 py-2 rounded-xl cursor-pointer">
                Ganti Nama
            </button>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-6xl mx-auto p-6 grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Area Game -->
        <div class="lg:col-span-2 bg-white/90 rounded-3xl shadow-xl p-6 border-4 border-white">
            <div class="flex flex-wrap justify-between items-center gap-3 mb-6 pb-4 border-b-2 border-sky-100">
                <div class="flex gap-2">
                    <button type="button" onclick="setLevel(1)" id="btn-lvl-1" class="btn-game px-4 py-2 rounded-xl font-bold text-sm bg-sky-500 text-white cursor-pointer">
                        Level 1 (16 Kartu)
                    </button>
                    <button type="button" onclick="setLevel(2)" id="btn-lvl-2" class="btn-game px-4 py-2 rounded-xl font-bold text-sm bg-sky-100 text-sky-700 hover:bg-sky-200 cursor-pointer">
                        Level 2 (24 Kartu)
                    </button>
                </div>

                <div class="flex items-center gap-2.5 text-xs sm:text-sm font-bold">
                    <div id="timer-box" class="bg-amber-50 text-amber-700 px-3 py-1.5 rounded-xl border-2 border-amber-200 transition-colors">
                        ⏱️ <span id="timer">60</span>d
                    </div>
                    <div class="bg-sky-50 text-sky-700 px-3 py-1.5 rounded-xl border-2 border-sky-200">
                        👣 <span id="moves">0</span>
                    </div>
                    <div class="bg-emerald-50 text-emerald-700 px-3 py-1.5 rounded-xl border-2 border-emerald-200">
                        ✨ <span id="matches">0</span>/<span id="total-pairs">8</span>
                    </div>
                </div>

                <button type="button" onclick="resetGame()" class="btn-game bg-amber-400 hover:bg-amber-500 text-slate-900 font-extrabold px-4 py-2 rounded-xl text-sm cursor-pointer">
                    🔄 Reset Game
                </button>
            </div>

            <div id="game-board" class="grid grid-cols-4 gap-3 sm:gap-4 mx-auto max-w-lg"></div>
        </div>

        <!-- Area Rank / Leaderboard -->
        <div class="bg-white/90 rounded-3xl shadow-xl p-6 border-4 border-white h-fit">
            <h2 class="text-lg font-extrabold text-sky-600 mb-4 flex items-center gap-2">
                🏆 Peringkat / Rank
            </h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-sky-100/80 text-sky-700 uppercase text-xs font-extrabold">
                        <tr>
                            <th class="px-3 py-2.5 rounded-l-xl">#</th>
                            <th class="px-3 py-2.5">Nama</th>
                            <th class="px-3 py-2.5">Lvl</th>
                            <th class="px-3 py-2.5">Sisa</th>
                            <th class="px-3 py-2.5 rounded-r-xl">Skor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sky-100">
                        @forelse($leaderboards as $index => $item)
                            <tr>
                                <td class="px-3 py-2.5 font-bold">
                                    @if($index == 0) 🥇
                                    @elseif($index == 1) 🥈
                                    @elseif($index == 2) 🥉
                                    @else {{ $index + 1 }}
                                    @endif
                                </td>
                                <td class="px-3 py-2.5 font-semibold">{{ $item->player_name ?? 'Pemain' }}</td>
                                <td class="px-3 py-2.5">
                                    <span class="bg-sky-100 text-sky-700 px-2 py-0.5 rounded-lg text-xs font-bold">L{{ $item->level }}</span>
                                </td>
                                <td class="px-3 py-2.5">{{ $item->time_seconds }}d</td>
                                <td class="px-3 py-2.5 font-extrabold text-emerald-600">{{ $item->points }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-6 text-slate-400 font-medium">Belum ada skor. Ayo main!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Login Formalitas (Cukup Isi Nama) -->
    <div id="name-modal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
        <div class="bg-white rounded-3xl max-w-sm w-full p-7 shadow-2xl border-4 border-sky-200 text-center">
            <div class="text-4xl mb-2">🎮</div>
            <h2 class="text-xl font-extrabold text-sky-600">Siapa Nama Kamu?</h2>
            <p class="text-xs text-slate-500 mt-1 mb-4">Cukup isi nama buat main dan masuk rank.</p>

            <form onsubmit="submitPlayerName(event)" class="space-y-3 text-left">
                <input id="input-player-name" type="text" required maxlength="30" placeholder="Ketik nama kamu..."
                    class="w-full px-4 py-2.5 rounded-xl border-2 border-sky-200 focus:border-sky-400 focus:outline-none text-sm font-medium">
                <button type="submit" class="btn-game w-full bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold py-3 rounded-2xl text-sm cursor-pointer">
                    Mulai Main
                </button>
            </form>
        </div>
    </div>

    <!-- Modal Menang -->
    <div id="win-modal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
        <div class="bg-white rounded-3xl p-8 max-w-sm w-full text-center shadow-2xl border-4 border-emerald-200">
            <div class="text-5xl mb-3">🏆</div>
            <h3 class="text-2xl font-extrabold text-slate-800 mb-1">Kamu Menang!</h3>
            <p class="text-xs text-slate-500 mb-4">Skor kamu sudah tersimpan ke rank.</p>

            <div class="bg-sky-50 rounded-2xl p-4 mb-5 text-sm space-y-1 border border-sky-100">
                <p>Pemain: <b id="modal-player">-</b></p>
                <p>Level: <b id="modal-level">1</b></p>
                <p>Sisa Waktu: <b id="modal-time">0</b> detik</p>
                <p>Langkah: <b id="modal-moves">0</b></p>
                <p class="text-base text-emerald-600 pt-1">Skor: <b id="modal-points">0</b></p>
            </div>

            <div class="flex gap-2 justify-center">
                <button type="button" onclick="closeModalAndReload()" class="btn-game bg-sky-500 hover:bg-sky-600 text-white font-bold px-4 py-2.5 rounded-xl text-sm cursor-pointer">
                    Main Lagi
                </button>
                <button type="button" id="btn-next-level" onclick="nextLevel()" class="btn-game bg-emerald-500 hover:bg-emerald-600 text-white font-bold px-4 py-2.5 rounded-xl text-sm cursor-pointer">
                    Level 2 ➡️
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Kalah (Waktu Habis) -->
    <div id="lose-modal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
        <div class="bg-white rounded-3xl p-8 max-w-sm w-full text-center shadow-2xl border-4 border-rose-200">
            <div class="text-5xl mb-3">⏰</div>
            <h3 class="text-2xl font-extrabold text-rose-600 mb-1">Waktu Habis, Kamu Kalah!</h3>
            <p class="text-xs text-slate-500 mb-4">Belum sempat mencocokkan semua kartu sebelum waktunya habis.</p>

            <div class="bg-rose-50 rounded-2xl p-4 mb-5 text-sm space-y-1 border border-rose-100">
                <p>Level: <b id="lose-level">1</b></p>
                <p>Pasangan Cocok: <b id="lose-matches">0</b>/<b id="lose-total">8</b></p>
                <p>Total Langkah: <b id="lose-moves">0</b></p>
            </div>

            <div class="flex gap-2 justify-center">
                <button type="button" onclick="retryCurrentLevel()" class="btn-game bg-rose-500 hover:bg-rose-600 text-white font-bold px-4 py-2.5 rounded-xl text-sm cursor-pointer">
                    🔄 Coba Lagi
                </button>
                <button type="button" onclick="switchFromLoseModal()" id="btn-switch-lvl-lose" class="btn-game bg-sky-500 hover:bg-sky-600 text-white font-bold px-4 py-2.5 rounded-xl text-sm cursor-pointer">
                    Level 2 ➡️
                </button>
            </div>
        </div>
    </div>

    <script>
        let currentPlayer = @json($playerName ?? '') || localStorage.getItem('psaj_player_name') || '';

        function openNameModal() {
            document.getElementById('input-player-name').value = currentPlayer;
            const modal = document.getElementById('name-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeNameModal() {
            const modal = document.getElementById('name-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function submitPlayerName(e) {
            e.preventDefault();
            const val = document.getElementById('input-player-name').value.trim();
            if (!val) return;

            currentPlayer = val;
            localStorage.setItem('psaj_player_name', currentPlayer);
            document.getElementById('nav-player-name').innerText = currentPlayer;

            fetch("{{ route('game.player') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ player_name: currentPlayer })
            }).finally(() => {
                closeNameModal();
            });
        }

        let currentLevel = 1;
        let cardsArray = [];
        let flippedCards = [];
        let matchedPairs = 0;
        let moves = 0;
        let timeLeft = 60;
        let timerInterval = null;
        let gameStarted = false;
        let gameOver = false;
        let lockBoard = false;

        const allEmojis = [
            '🐶', '🐱', '🐭', '🐹',
            '🐰', '🦊', '🐻', '🐼',
            '🐨', '🐯', '🦁', '🐮'
        ];

        function getInitialTime(level) {
            return level === 1 ? 60 : 90;
        }

        function updateTimerDisplay() {
            document.getElementById('timer').innerText = timeLeft;
            const timerBox = document.getElementById('timer-box');
            if (timeLeft <= 10) {
                timerBox.className = 'bg-rose-100 text-rose-700 px-3 py-1.5 rounded-xl border-2 border-rose-300 animate-pulse transition-colors';
            } else {
                timerBox.className = 'bg-amber-50 text-amber-700 px-3 py-1.5 rounded-xl border-2 border-amber-200 transition-colors';
            }
        }

        function setLevel(level) {
            currentLevel = level;
            document.getElementById('btn-lvl-1').className = level === 1
                ? 'btn-game px-4 py-2 rounded-xl font-bold text-sm bg-sky-500 text-white cursor-pointer'
                : 'btn-game px-4 py-2 rounded-xl font-bold text-sm bg-sky-100 text-sky-700 hover:bg-sky-200 cursor-pointer';

            document.getElementById('btn-lvl-2').className = level === 2
                ? 'btn-game px-4 py-2 rounded-xl font-bold text-sm bg-sky-500 text-white cursor-pointer'
                : 'btn-game px-4 py-2 rounded-xl font-bold text-sm bg-sky-100 text-sky-700 hover:bg-sky-200 cursor-pointer';

            const board = document.getElementById('game-board');
            board.className = level === 1
                ? 'grid grid-cols-4 gap-3 sm:gap-4 mx-auto max-w-lg'
                : 'grid grid-cols-4 sm:grid-cols-6 gap-2.5 sm:gap-3 mx-auto max-w-2xl';

            resetGame();
        }

        function shuffle(array) {
            for (let i = array.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [array[i], array[j]] = [array[j], array[i]];
            }
            return array;
        }

        function initGame() {
            const pairCount = currentLevel === 1 ? 8 : 12;
            document.getElementById('total-pairs').innerText = pairCount;

            const selectedEmojis = allEmojis.slice(0, pairCount);
            cardsArray = shuffle([...selectedEmojis, ...selectedEmojis]);

            const board = document.getElementById('game-board');
            board.innerHTML = '';

            cardsArray.forEach((emoji) => {
                const card = document.createElement('div');
                card.className = 'card perspective aspect-square';
                card.dataset.emoji = emoji;
                card.innerHTML = `
                    <div class="card-inner">
                        <div class="card-front">
                            <span class="text-white/90 text-2xl font-extrabold">🐾</span>
                        </div>
                        <div class="card-back">
                            <span class="text-3xl sm:text-4xl select-none">${emoji}</span>
                        </div>
                    </div>
                `;
                card.addEventListener('click', () => flipCard(card));
                board.appendChild(card);
            });
        }

        function startTimer() {
            if (gameStarted || gameOver) return;
            gameStarted = true;
            timerInterval = setInterval(() => {
                timeLeft--;
                if (timeLeft <= 0) {
                    timeLeft = 0;
                    updateTimerDisplay();
                    handleLose();
                } else {
                    updateTimerDisplay();
                }
            }, 1000);
        }

        function flipCard(card) {
            if (!currentPlayer) {
                openNameModal();
                return;
            }
            if (gameOver || lockBoard) return;
            if (card.classList.contains('flipped') || card.classList.contains('matched')) return;

            startTimer();
            card.classList.add('flipped');
            flippedCards.push(card);

            if (flippedCards.length === 2) {
                moves++;
                document.getElementById('moves').innerText = moves;
                checkMatch();
            }
        }

        function checkMatch() {
            lockBoard = true;
            const [card1, card2] = flippedCards;
            const isMatch = card1.dataset.emoji === card2.dataset.emoji;

            if (isMatch) {
                card1.classList.add('matched');
                card2.classList.add('matched');
                matchedPairs++;
                document.getElementById('matches').innerText = matchedPairs;
                flippedCards = [];
                lockBoard = false;

                const totalPairs = currentLevel === 1 ? 8 : 12;
                if (matchedPairs === totalPairs) {
                    handleWin();
                }
            } else {
                setTimeout(() => {
                    if (!gameOver) {
                        card1.classList.remove('flipped');
                        card2.classList.remove('flipped');
                    }
                    flippedCards = [];
                    lockBoard = false;
                }, 800);
            }
        }

        function handleLose() {
            clearInterval(timerInterval);
            gameOver = true;
            lockBoard = true;

            const totalPairs = currentLevel === 1 ? 8 : 12;
            document.getElementById('lose-level').innerText = currentLevel;
            document.getElementById('lose-matches').innerText = matchedPairs;
            document.getElementById('lose-total').innerText = totalPairs;
            document.getElementById('lose-moves').innerText = moves;

            const switchBtn = document.getElementById('btn-switch-lvl-lose');
            if (currentLevel === 1) {
                switchBtn.innerText = 'Level 2 ➡️';
                switchBtn.dataset.targetLevel = '2';
            } else {
                switchBtn.innerText = '⬅️ Level 1';
                switchBtn.dataset.targetLevel = '1';
            }

            const modal = document.getElementById('lose-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function retryCurrentLevel() {
            const modal = document.getElementById('lose-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            resetGame();
        }

        function switchFromLoseModal() {
            const target = Number(document.getElementById('btn-switch-lvl-lose').dataset.targetLevel || 2);
            const modal = document.getElementById('lose-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            setLevel(target);
        }

        function handleWin() {
            clearInterval(timerInterval);
            gameOver = true;

            // Kirim sisa waktu ke backend agar bisa jadi bonus skor di rank
            fetch("{{ route('game.score') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    player_name: currentPlayer || 'Pemain',
                    level: currentLevel,
                    moves: moves,
                    time_seconds: timeLeft
                })
            })
            .then(res => res.json())
            .then(data => {
                document.getElementById('modal-player').innerText = currentPlayer || 'Pemain';
                document.getElementById('modal-level').innerText = currentLevel;
                document.getElementById('modal-time').innerText = timeLeft;
                document.getElementById('modal-moves').innerText = moves;
                document.getElementById('modal-points').innerText = data.points;

                document.getElementById('btn-next-level').style.display = currentLevel === 1 ? 'inline-block' : 'none';

                const modal = document.getElementById('win-modal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
        }

        function resetGame() {
            clearInterval(timerInterval);
            timeLeft = getInitialTime(currentLevel);
            moves = 0;
            matchedPairs = 0;
            flippedCards = [];
            gameStarted = false;
            gameOver = false;
            lockBoard = false;

            updateTimerDisplay();
            document.getElementById('moves').innerText = '0';
            document.getElementById('matches').innerText = '0';

            initGame();
        }

        function closeModalAndReload() {
            location.reload();
        }

        function nextLevel() {
            document.getElementById('win-modal').classList.add('hidden');
            document.getElementById('win-modal').classList.remove('flex');
            setLevel(2);
        }

        if (currentPlayer) {
            document.getElementById('nav-player-name').innerText = currentPlayer;
        } else {
            openNameModal();
        }

        timeLeft = getInitialTime(currentLevel);
        updateTimerDisplay();
        initGame();
    </script>
</body>
</html>