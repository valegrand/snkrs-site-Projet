        </main> <!-- fermeture de <main> -->
    </div> <!-- fermeture de .wrapper -->

    <footer>
        <div class="footer-banniere">
            <p>
                &copy; <?= date('Y') ?> SNKRS. Tous droits réservés. |
                <a href="#" onclick="document.getElementById('modal-legales').style.display='block'; return false;">Mentions légales</a> |
                <a href="#" onclick="document.getElementById('modal-rgpd').style.display='block'; return false;">Politique de confidentialité (RGPD)</a>
            </p>
        </div>
    </footer>

    <!-- ✅ Modale Mentions légales -->
    <div id="modal-legales" class="modal-rgpd">
        <div class="modal-content">
            <span class="close" onclick="document.getElementById('modal-legales').style.display='none';">&times;</span>
            <h3>Mentions légales</h3>
            <p>
                Ce site est édité par l'équipe étudiante SNKRS dans le cadre d’un projet pédagogique.<br>
                Responsable de publication : Valentin<br>
                Hébergeur : Serveur local (WAMP)<br>
                Les contenus présents sont fictifs et à usage académique uniquement.
            </p>
        </div>
    </div>

    <!-- ✅ Modale RGPD -->
    <div id="modal-rgpd" class="modal-rgpd">
        <div class="modal-content">
            <span class="close" onclick="document.getElementById('modal-rgpd').style.display='none';">&times;</span>
            <h3>Politique de confidentialité (RGPD)</h3>
            <p>
                Conformément au Règlement Général sur la Protection des Données (RGPD), vos données personnelles sont utilisées uniquement dans le cadre de la gestion de vos commandes, de votre compte client, et ne sont jamais revendues. Vous pouvez à tout moment accéder, modifier ou supprimer vos données via l’espace “Mon compte” ou en contactant le support.
            </p>
        </div>
    </div>
</body>
</html>
