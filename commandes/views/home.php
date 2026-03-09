
<style>
      /* Global styles */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Arial', sans-serif;
        background-color: #f0f0f0;
        color: #333;
        height: 100vh;
    }

    /* Header styles */
    header {
        background-color: #2d3e50;
        padding: 20px 0;
        color: white;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    header .container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 20px;
    }

    header h1 {
        font-size: 26px;
        font-weight: bold;
    }

    header nav ul {
        list-style-type: none;
        display: flex;
        gap: 20px;
    }

    header nav ul li {
        font-size: 18px;
    }

    header nav ul li a {
        color: white;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    header nav ul li a:hover {
        color: #e74c3c;
    }

    /* Main section */
    main {
        margin: 40px 0;
        height: 100%;
    }

    /* Intro section */
    .intro {
        background-color: #3498db;
        color: white;
        padding: 60px 20px;
        text-align: center;
        border-radius:0 0 12px 12px;
    }

    .intro h2 {
        font-size: 36px;
        margin-bottom: 20px;
    }

    .intro p {
        font-size: 18px;
        margin-bottom: 20px;
    }

    .cta {
        background-color: #e74c3c;
        color: white;
        padding: 15px 30px;
        text-decoration: none;
        border-radius: 5px;
        font-size: 18px;
        transition: background-color 0.3s ease;
    }

    .cta:hover {
        background-color: #c0392b;
    }

    /* Features section */
    .features {
        background-color: #ffffff;
        padding: 40px 20px;
    }

    .features h2 {
        font-size: 28px;
        text-align: center;
        margin-bottom: 40px;
    }

    .feature-list {
        display: flex;
        justify-content: space-around;
        gap: 30px;
    }

    .feature-item {
        width: 30%;
        background-color: #f9f9f9;
        padding: 20px;
        text-align: center;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }

    .feature-item:hover {
        transform: translateY(-10px);
    }

    .feature-item h3 {
        font-size: 22px;
        margin-bottom: 10px;
    }

    .feature-item p {
        font-size: 16px;
    }

    /* Footer styles */
    footer {
        background-color: #2d3e50;
        color: white;
        text-align: center;
        padding: 20px 0;
        margin-top: 40px;
    }

     </style>

<section class="intro">
            <div class="container">
                <h2>Bienvenue dans l'outil de gestion des ateliers de couture <br></h2>
                <div class="logoA"><span class="logo-primary">Tailor</span><span class="logo-secondary">Flow</span></div>
                <p>Optimisez la gestion de vos commandes, clients et rendez_vous avec une interface simple et efficace.</p>
                <a href="indx.php?page=action" class="cta">Commencer</a>
            </div>
</section>
<section class="features">
            <div class="container">
                <h2>Fonctionnalités principales</h2>
                <div class="feature-list">
                    <div class="feature-item">
                        <h3>Gestion des Commandes</h3>
                        <p>Suivez l'état et le traitement de chaque commande en temps réel.</p>
                    </div>
                    <div class="feature-item">
                        <h3>Suivi des Clients</h3>
                        <p>Enregistrez et gérez les informations de vos clients pour un suivi optimal.</p>
                    </div>
                    <div class="feature-item">
                        <h3>Gestion des rendez_vous</h3>
                        <p>prenez des rendez_vous et le système se chargera de  vous le notifier.</p>
                    </div>
                </div>
            </div>
</section>