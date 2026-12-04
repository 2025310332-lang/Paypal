<!DOCTYPE html>
<html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
    </head>
    <body>
        <script src="https://www.paypal.com/sdk/js?client-id=test&currency=MXN"></script>
        <div id="paypal-button-container"></div>
        <script>
            paypal.Buttons({
                style:{
                    color:'blue',
                    shape:'pill',
                    label:'pay'
                },
                //Creamos la funciones
                //Crear orden por default
                createOrder: function(data,actions){
                    return actions.order.create({
                        purchase_units:[{
                            amount:{
                                value:100
                            }
                        }]
                    });
                },
                //En caso de pago
                onApprove: function(data,actions){
                    actions.order.capture().then(function(detalles){
                        window.location.href="completado.php"
                    });
                },
                //Eliminar orden en caso de que el usuario decida no comprar
                onCancel: function(data){
                    alert("Pago cancelado");
                    console.log(data);
                }
            }).render('#paypal-button-container');
        </script>
    </body>
</html>