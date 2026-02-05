<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appspine | Strategic Product Engineering</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Space Grotesk', 'sans-serif'],
                    },
                    colors: {
                        primary: '#0a5ed7',
                    }
                }
            }
        }
    </script>

    <style>
        /* --- Custom Cursor --- */
        .cursor-dot {
            width: 8px;
            height: 8px;
            background: #1a1d26;
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            border-radius: 50%;
            transform: translate(-50%, -50%);
        }

        .cursor-circle {
            width: 40px;
            height: 40px;
            border: 1px solid rgba(0, 0, 0, 0.2);
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.3s, height 0.3s;
        }

        .cursor-circle.active {
            width: 70px;
            height: 70px;
            border-color: #0a5ed7;
            background: rgba(10, 94, 215, 0.05);
        }

        /* --- Marquee Animation --- */
        @keyframes scroll {
            from {
                transform: translateX(0);
            }

            to {
                transform: translateX(-50%);
            }
        }

        .animate-marquee {
            display: flex;
            animation: scroll 30s linear infinite;
        }

        /* --- 3D & Floating Animations --- */
        .iso-device-stack {
            transform-style: preserve-3d;
        }

        @keyframes float-slow {

            0%,
            100% {
                transform: translateY(0px) rotateX(60deg) rotateZ(-45deg);
            }

            50% {
                transform: translateY(-20px) rotateX(60deg) rotateZ(-45deg);
            }
        }

        @keyframes float-fast {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-15px);
            }
        }

        .animate-float-slow {
            animation: float-slow 6s ease-in-out infinite;
        }

        .animate-float-device {
            animation: float-fast 4s ease-in-out infinite;
        }

        /* --- UI Polish --- */
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="bg-[#f8fafd] text-[#1a1d26] overflow-x-hidden cursor-none">

    <div class="cursor-dot"></div>
    <div class="cursor-circle"></div>

    <?php include 'components/header.php'; ?>

    <main>
        <?php
        // Core Sections
        include 'components/hero.php';
        include 'components/marquee.php';
        include 'components/about.php';
        include 'components/industries.php';
        include 'components/services.php';
        include 'components/tech-stack.php'; 
        include 'components/process.php';
        include 'components/collaboration.php';
        include 'components/contact.php';
        ?>
    </main>

    <?php include 'components/footer.php'; ?>

    <script src="script.js"></script>
</body>

</html>