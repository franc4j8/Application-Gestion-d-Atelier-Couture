
<style>
    .content {
  
    flex-grow: 1;
    background-color: #fff;
    overflow-y: auto;
    }


.options {
    text-align: center;
    padding: 30px;
    animation: fadeIn 1.5s ease-out;
}

.options h2 {
    font-size: 36px;
    color: #34495e;
    margin-bottom: 10px;
}

.subtitle {
    font-size: 18px;
    color: #7f8c8d;
    margin-bottom: 40px;
}

.option-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 30px;
    margin-top: 30px;
}


.option-item {
    background-color: #ecf0f1;
    padding: 10px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    text-align: center;
    transition: transform 0.4s ease, box-shadow 0.4s ease, background-color 0.3s ease;
}

.option-item:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
    background-color: #f9f9f9;
}

.option-item .icon {
    font-size: 40px;
    color: #2A3D66;
    margin-bottom: 20px;
    transition: color 0.3s ease;
}

.option-item:hover .icon {
    color: #c0392b;
}

.option-item h3 {
    font-size: 26px;
    color: #34495e;
    margin-bottom: 10px;
    font-weight: 600;
}

.option-item p {
    font-size: 16px;
    color: #7f8c8d;
    margin-bottom: 20px;
    line-height: 1.5;
}

.cta {
    background: linear-gradient(90deg, #2A3D66, #c0392b);
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 8px;
    font-size: 14px;
    display: inline-block;
    transition: background 0.3s ease, transform 0.3s ease;
}

.cta:hover {
    background: linear-gradient(90deg, #c0392b, #e74c3c);
    transform: scale(1.05);
}

/* Animation for fade-in effect */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>


<main class="content">
            <section class="options">
                <h2>Choisissez une option</h2>
                <p class="subtitle">Sélectionnez l'action que vous souhaitez entreprendre.</p>
                <div class="option-list">
                    <div class="option-item">
                        <div class="icon"><i class="fas fa-user-plus"></i></div>
                        <h3>Ajouter un Client</h3>
                        <p>Ajoutez un nouveau client à votre base de données.</p>
                        <a href="indx.php?page=addCustomer" class="cta">Ajouter</a>
                    </div>
                    <div class="option-item">
                        <div class="icon"><i class="fas fa-box"></i></div>
                        <h3>Prendre une Commande</h3>
                        <p>Enregistrez une nouvelle commande pour un client.</p>
                        <a href="indx.php?page=addCmd" class="cta">Prendre Commande</a>
                    </div>
                    <div class="option-item">
                        <div class="icon"><i class="fas fa-calendar-check"></i></div>
                        <h3>Prendre un Rendez-vous</h3>
                        <p>Planifiez un rendez-vous avec un client.</p>
                        <a href="#" class="cta"    data-bs-toggle="modal"
                        data-bs-target="#addModalRdv">Prendre Rendez-vous</a>
                    </div>
                    <div class="option-item">
                        <div class="icon"><i class="fas fa-cogs"></i></div>
                        <h3>Ajouter un Accessoire</h3>
                        <p>Ajoutez des accessoires à votre inventaire.</p>
                        <a href="indx.php?page=addFourniture" class="cta">Ajouter Accessoire</a>
                    </div>
                </div>
    </section>
</main>


 