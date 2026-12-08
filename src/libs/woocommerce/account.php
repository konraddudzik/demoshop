<?php
add_action('woocommerce_after_customer_login_form', 'customregister', 0);
function customregister(){
       ?>
       <div class="regibtns">
              <div class="regist">
                     <h2 class="section__title">Nie masz konta? </h2>
                     <div class="notaccount">Zarejestruj się!</div>
                     <div class="registwhy">
                            <b>Dlaczego warto posiadać konto?</b>
                            <ul>
                                   <li>Szybsze zakupy</li>
                                   <li>Dostępna histora zamówień</li>
                                   <li>Śledź status swojego zamówienia</li>
                                   <li>Liczne rabaty i promocje</li>
                            </ul>
                     </div>
              </div>
              <div class="logist hideac">
                     <h2 class="section__title section__title--center">Logowanie</h2>
                     <div class="notlogin">Masz konto? Zaloguj się!</div>
              </div>
       </div>

       <?php
}