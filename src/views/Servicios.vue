<template>
  <div>
    <b-card-group deck class="servicios">
      <b-card no-body id="card1" class="overflow-hidden" style="max-width: 540px">
        <b-row no-gutters>
          <b-col md="6">
            <b-card-img
              :src="require('../assets/CORTADORA.png')"
              alt="Image"
              class="rounded-0"
            ></b-card-img>
          </b-col>
          <b-col md="6">
            <b-card-body title="Corte con Cizalla">
              <b-card-text>
                El corte por Cizalla es un proceso mecánico de corte recto de chapa metálica
                que se caracteriza por emplear dos cuchillas que se deslizan entre sí. 
                Se basa en un aplastamiento, seguido por un corte parcial por penetración
                en la superficie de la pieza.
              </b-card-text>
            </b-card-body>
          </b-col>
        </b-row>
      </b-card>
      <b-card no-body id="card1" class="overflow-hidden" style="max-width: 540px">
        <b-row no-gutters>
          <b-col md="6">
            <b-card-img
              :src="require('../assets/dobladora.jpg')"
              alt="Image"
              class="rounded-0"
            ></b-card-img>
          </b-col>
          <b-col md="6">
            <b-card-body title="Doblez">
              <b-card-text>
                 El doblado es uno de los procesos de la manipulación del metal, en el cual
                 la fuerza es aplicada a una lámina de metal, haciendo que se doble en el 
                 ángulo y la forma deseada. Por lo general el doblado se hace en un solo eje,
                 pero la repetición de varias operaciones pueden lograr crear una pieza compleja.
              </b-card-text>
            </b-card-body>
          </b-col>
        </b-row>
      </b-card>
    </b-card-group>
    <b-card-group deck class="servicios">
      <b-card no-body id="card2" class="overflow-hidden" style="max-width: 540px">
        <b-row no-gutters>
          <b-col md="6">
            <b-card-img
              :src="require('../assets/plasma.jpg')"
              alt="Image"
              class="rounded-0"
            ></b-card-img>
          </b-col>
          <b-col md="6">
            <b-card-body title="Corte con Plasma">
              <b-card-text>
                El corte con plasma consiste en provocar un arco eléctrico estrangulado a través 
                de la sección de la boquilla del soplete, sumamente pequeña, lo que concentra
                extraordinariamente la energía cinética del gas empleado, ionizándolo,
                y por polaridad adquiere la propiedad de cortar.
              </b-card-text>
            </b-card-body>
          </b-col>
        </b-row>
      </b-card>
      <b-card no-body id="card2" class="overflow-hidden" style="max-width: 540px">
        <b-row no-gutters>
          <b-col md="6">
            <b-card-img
              :src="require('../assets/prueba4.jpg')"
               alt="Image"
              class="rounded-0"
            ></b-card-img>
          </b-col>
          <b-col md="6">
            <b-card-body title="Oxicorte">
              <b-card-text>
                El oxicorte es un proceso de corte de planchas metálicas en las
                que el material se divide gracias al calentamiento de la pieza 
                metálica mediante el uso del oxígeno y propano.El servicio de 
                oxicorte permite el corte de piezas de variable grosor y tamaño.
              </b-card-text>
            </b-card-body>
          </b-col>
        </b-row>
      </b-card>
    </b-card-group>
    <b-card-group deck class="servicios">
      <b-card no-body id="card1" class="overflow-hidden" style="max-width: 540px">
        <b-row no-gutters>
          <b-col md="6">
            <b-card-img
              :src="require('../assets/prueba5.jpg')"
              alt="Image"
              class="rounded-0"
            ></b-card-img>
          </b-col>
          <b-col md="6">
            <b-card-body title="Soldadura">
              <b-card-text>
                La soldadura es un proceso utilizado para unir piezas metálicas. 
                Consiste en aplicar una corriente eléctrica para sobrecalentar y 
                fundir el metal el cual, al enfriarse, queda fijo.
                <br>
                <br>
                <ul>
                  <li>Soldadura MIG.</li>
                  <li>Soldadura TIC.</li>
                  <li>Soldadrura Revestida</li>
                </ul>
              </b-card-text>
            </b-card-body>
          </b-col>
        </b-row>
      </b-card>
      <b-card no-body id="card1" class="overflow-hidden" style="max-width: 540px">
        <b-row no-gutters>
          <b-col md="6">
            <b-card-img 
              :src="require('../assets/prueba3.jpg')"
              alt="Image"
              class="rounded-0"
            ></b-card-img>
          </b-col>
          <b-col md="6">
            <b-card-body title="Rolado">
              <b-card-text>
                El rolado es un proceso común para la manufactura de tubos de 
                acero, el cual consiste en un proceso continuo en el que una 
                lámina es sometida a una serie de rodillos que le proporcionan
                a la tira de acero de una forma específica.
              </b-card-text>
            </b-card-body>
          </b-col>
        </b-row>
      </b-card>
    </b-card-group>
    <b-card-group deck class="servicios">
      <b-card no-body id="card2" class="overflow-hidden" style="max-width: 540px">
        <b-row no-gutters>
          <b-col md="6">
            <b-card-img
              :src="require('../assets/prueba2.jpg')"
              alt="Image"
              class="rounded-0"
            ></b-card-img>
          </b-col>
          <b-col md="6">
            <b-card-body title="Punzonado">
              <b-card-text>
                El punzonado es una operación mecánica que consiste en perforar
                (corte cerrado) una lámina metálica por medio de un corte o 
                deformación sin arranque de viruta.Es un proceso en frío de corte de lámina y placa 
                mediante un punzón ó matriz. 
              </b-card-text>
            </b-card-body>
          </b-col>
        </b-row>
      </b-card>
      <b-card no-body id="card2" class="overflow-hidden" style="max-width: 540px">
        <b-row no-gutters>
          <b-col md="6">
            <b-card-img
              :src="require('../assets/prueba1.jpg')"
              alt="Image"
              class="rounded-0"
            ></b-card-img>
          </b-col>
          <b-col md="6">
            <b-card-body title="Servicio de Torno">
              <b-card-text>
                El torneado es un proceso de mecanizado por arranque de viruta, es decir, parte
                del material inicial de la pieza es eliminado hasta darle la forma deseada al
                producto. La máquina que lleva a cabo este proceso es el torno.
              </b-card-text>
            </b-card-body>
          </b-col>
        </b-row>
      </b-card>
    </b-card-group>
  </div>
</template>
<script>
export default {
  data() {
    return {};
  },
};
</script>
<style>
.servicios {
  font-size: 13px;
  margin-top: 30px;
  margin-left: auto;
  margin-right: auto;
}
#card1{
  margin-left: auto;
  margin-right: auto;
  border: solid 2px #A6323B;
}
#card2{
  margin-left: auto;
  margin-right: auto;
 border: solid 2px #545456;
}
</style>