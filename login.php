<?php require_once __DIR__ . '/inc/asset.php'; ?>
<?php include 'inc/decoration.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>💖 Astroid Orbit Hub | Login</title>

    <link href="<?= asset('/src/styles/output.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
    <link rel="stylesheet" href="<?= asset('/src/assets/overrides.css') ?>">
    <link rel="icon" href="favicon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <meta name="description" content="Astroid enables seamless integration of Discord, Guilded, Nerimity, and Revolt servers. Messaging across platforms, fostering streamlined communication on community growth. Expand your reach and engage with a broader audience, accelerating online community development.">
    <meta name="author" content="💖 Astroid Orbit Hub">
    <meta content="#3D66EEFF" data-react-helmet="true" name="theme-color">
    <meta property="og:image" content="favicon.png">

</head>

<body class="bg-gray-900">

    <div class="flex items-center justify-center min-h-screen bg-gray-900">
        <div class="absolute inset-0 animate-fade animate-duration-[3000ms]">
            <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:rgb(61,96,255);stop-opacity:0.9" />
                        <stop offset="100%" style="stop-color:rgb(52, 213, 235);stop-opacity: 0.9em;" />
                    </linearGradient>
                    <filter id="blur" x="-50%" y="-50%" width="200%" height="200%">
                        <feGaussianBlur in="SourceGraphic" stdDeviation="40" />
                    </filter>
                </defs>
                <rect width="100%" height="100%" fill="url(#grid)" />
                <circle cx="30%" cy="30%" r="20%" fill="url(#grad1)" filter="url(#blur)" opacity="0.5" />
                <circle cx="70%" cy="70%" r="25%" fill="url(#grad1)" filter="url(#blur)" opacity="0.5" />
                <circle cx="50%" cy="50%" r="15%" fill="url(#grad1)" filter="url(#blur)" opacity="0.5" />
            </svg>
        </div>
        <div class="w-full max-w-md p-8 bg-gray-900 rounded-lg shadow-md border-gray-700 border z-50 animate-fade-down animate-duration-[1000ms]">
            <h2 class="text-2xl font-bold text-blue-200">Astroid Orbit Hub</h2>
            <p class="text-sm text-gray-400">Run <code class="text-blue-300">/dashboard</code> on your server to get a one-time access code, then enter it below. The code is valid for 5 minutes.</p>
            <div class="mt-8 space-y-6">
                <div class="error-container bg-red-900 border border-red-300 text-white p-2 rounded mb-4" id="error-container" style="display: none;">
                    <span id="error">Meow meow</span>
                </div>
                <form id="code-form" class="space-y-3" autocomplete="off">
                    <input id="access-code" type="text" inputmode="text" autocapitalize="characters" spellcheck="false" maxlength="9" required aria-label="Access code" class="block w-full px-3 py-3 border bg-gray-800 border-gray-700 placeholder-gray-500 text-gray-100 rounded-md text-center font-mono text-xl tracking-[0.3em] uppercase focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="XXXX-XXXX">
                    <button id="code-login" type="submit" class="relative flex justify-center w-full px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Sign in with access code
                    </button>
                </form>
                <div class="flex items-center gap-3 text-xs text-gray-500">
                    <span class="flex-1 border-t border-gray-700"></span>or use an endpoint token<span class="flex-1 border-t border-gray-700"></span>
                </div>
                <div class="rounded-md shadow-sm -space-y-px">
                    <div>
                        <input id="endpoint-id" name="email" type="text" autocomplete="token" required class="relative block w-full px-3 py-2 border bg-gray-800 border-gray-700 placeholder-gray-500 text-gray-200 rounded-t-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm" placeholder="Endpoint ID">
                    </div>
                    <div>
                        <input id="token" name="password" type="password" autocomplete="current-password" required class="relative block w-full px-3 py-2 border bg-gray-800 border-gray-700 placeholder-gray-500 text-gray-200 rounded-b-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm" placeholder="Token">
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <div class="text-sm">
                        <a href="https://docs.astroid.cc/api/get-started/getting-an-endpoint-token#generateing-a-new-token" class="font-medium text-blue-500 hover:text-blue-400">Forgot your token?</a>
                    </div>
                </div>
                <div>
                    <button id="login" class="relative flex justify-center w-full px-4 py-2 text-sm font-medium text-white bg-gray-800 border border-gray-600 rounded-md group hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Sign in with token
                    </button>
                </div>
                <div class="mt-4 mx-4">
                    <button id="oauth_github" class="relative flex justify-center items-center w-full px-4 py-2 text-sm font-medium text-white bg-gray-800 border border-transparent rounded-md group hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                        <i class="fab fa-github pr-2"></i> Sign in with GitHub
                    </button>
                </div>
                <div class="mt-2 mx-4">
                    <button id="oauth_discord" class="relative flex justify-center items-center w-full px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md group hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <i class="fab fa-discord pr-2"></i> Sign in with Discord
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showError(message) {
            const errorContainer = document.getElementById("error-container");
            document.getElementById("error").innerText = message;
            errorContainer.style.display = "block";
        }

        // Normalise what the user types/pastes into the XXXX-XXXX format the API hands out.
        const codeInput = document.getElementById("access-code");
        codeInput.addEventListener("input", function() {
            const raw = codeInput.value.toUpperCase().replace(/[^A-Z0-9]/g, "").slice(0, 8);
            codeInput.value = raw.length > 4 ? raw.slice(0, 4) + "-" + raw.slice(4) : raw;
        });

        document.getElementById("code-form").addEventListener("submit", async function(event) {
            event.preventDefault();
            document.getElementById("error-container").style.display = "none";

            const code = codeInput.value.trim();
            if (code.replace("-", "").length !== 8) {
                showError("Access codes have 8 characters, like ABCD-2345");
                return;
            }

            const button = document.getElementById("code-login");
            button.disabled = true;
            try {
                const response = await fetch("https://api.astroid.cc/dashboard/login", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ code })
                });

                if (response.status === 200) {
                    const data = await response.json();
                    localStorage.setItem("token", data.token);
                    localStorage.setItem("endpoint_id", data.endpointId);
                    if (data.expiresAt) localStorage.setItem("session_expires_at", data.expiresAt);
                    window.location.href = "/dashboard";
                    return;
                }

                if (response.status === 401) {
                    showError("This access code is invalid or has expired. Run /dashboard again for a new one.");
                } else if (response.status === 429) {
                    showError("Too many failed attempts. Please wait a few minutes and try again.");
                } else if (response.status === 400) {
                    showError("Please enter an access code");
                } else {
                    showError("An unexpected error occurred");
                }
            } catch (e) {
                showError("Couldn't reach the Astroid API. Please try again.");
            } finally {
                button.disabled = false;
            }
        });

        // Links from the bot carry the code as ?code=XXXX-XXXX: fill it in and sign in right away.
        (function() {
            const params = new URLSearchParams(window.location.search);
            const linkCode = params.get("code");
            if (!linkCode) return;
            // Drop the one-time code from the address bar and history.
            params.delete("code");
            const query = params.toString();
            history.replaceState(null, "", window.location.pathname + (query ? "?" + query : "") + window.location.hash);
            codeInput.value = linkCode;
            codeInput.dispatchEvent(new Event("input"));
            document.getElementById("code-form").requestSubmit();
        })();

        document.getElementById("login").onclick = async function() {
            localStorage.setItem("token", document.getElementById("token").value);
            await login();
        };

        document.getElementById("oauth_github").onclick = function() {
            window.location.href = `https://auth.astroid.cc/auth/login/github?ref=${window.location.href}`;
        };

        document.getElementById("oauth_discord").onclick = function() {
            window.location.href = `https://auth.astroid.cc/auth/login/discord?ref=${window.location.href}`;
        };

        function getUrlParameter(name) {
            name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
            var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
            var results = regex.exec(location.search);
            return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
        }

        document.addEventListener("DOMContentLoaded", async function() {
            const endpointParam = getUrlParameter('endpoint');
            const tokenParam = getUrlParameter('token');
            const avatarParam = getUrlParameter('avatar');

            if (endpointParam) {
            document.getElementById('endpoint-id').value = endpointParam;
            }

            if (tokenParam) {
            document.getElementById('token').value = tokenParam;
            }

            if (avatarParam) {
                localStorage.setItem("avatar", avatarParam);
            }

            const urlParams = new URLSearchParams(window.location.search);
            const avatar_url = urlParams.get("avatar") || null;
            const token = urlParams.get("token");
            var endpoint_id = localStorage.getItem("endpoint_id") || null;
            if (token == null) {
                document.getElementById("login-popup").style.display = "block";
            } else {
                console.log(endpoint_id);
                console.log(token);
                document.getElementById("token").value = token;
                localStorage.setItem("token", token);
                await login();
                window.location.search = "";
            }
        });

        async function login() {
            const errorContainer = document.querySelector(".error-container");
            if (errorContainer) {
                errorContainer.style.display = "none";
            }

            const endpoint_id = document.getElementById("endpoint-id").value;
            const token = document.getElementById("token").value;
            const apiUrl = `https://api.astroid.cc/${endpoint_id}?token=${token}`;

            await fetch(apiUrl).then(async (response) => {
                if (response.status == 200) {
                    var data = await response.json();
                    console.log(data);
                    console.log(data.config.isbeta);
                    if (data.config.isbeta != true) {
                        if (errorContainer) {
                            errorContainer.style.display = "block";
                            document.getElementById("error").innerText =
                                "Only beta endpoints are supported at the moment";
                        }
                    } else {
                        localStorage.setItem("token", token);
                        localStorage.setItem("endpoint_id", endpoint_id);
                        localStorage.removeItem("session_expires_at");
                        window.location.href = "/dashboard";
                    }
                } else if (response.status == 404) {
                    if (errorContainer) {
                        errorContainer.style.display = "block";
                        document.getElementById("error").innerText =
                            "This endpoint does not exist";
                    }
                } else if (response.status == 401) {
                    if (errorContainer) {
                        errorContainer.style.display = "block";
                        document.getElementById("error").innerText =
                            "You are not authorized to access this endpoint";
                    }
                } else {
                    if (errorContainer) {
                        errorContainer.style.display = "block";
                        document.getElementById("error").innerText =
                            "An unexpected error occurred";
                    }
                }
            });
        }
    </script>
</body>
<?php include 'inc/scripts.php'; ?>
<script>
    const nav = document.querySelector('.nav');
    window.addEventListener('scroll', fixNav);

    function fixNav() {
        if (window.scrollY > nav.offsetHeight + 10) {
            nav.classList.add('active');
        } else {
            nav.classList.remove('active');
        }
    }

    var item = document.getElementsByClassName('item');

    for (let i = 0; i < item.length; i++) {
        item[i].addEventListener('click', function(el) {

            el.currentTarget.classList.toggle('item--open');

            for (let i = 0; i < item.length; i++) {
                if (item[i] !== el.currentTarget && item[i].className === "item item--open") {
                    item[i].classList.remove('item--open');
                }
            }
        });
    };

    function toggleDropdown() {
        var dropdown = document.getElementById("dropdown");
        if (dropdown.style.display === "block") {
            dropdown.style.display = "none";
        } else {
            dropdown.style.display = "block";
        }
    }
</script>

</html>