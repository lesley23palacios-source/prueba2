document.addEventListener(
    "DOMContentLoaded",
    function () {


    /* =====================================================
       PERCENTILES CDC
    ===================================================== */

    const percentiles = [

        "P3",
        "P5",
        "P10",
        "P25",
        "P50",
        "P75",
        "P90",
        "P95",
        "P97"

    ];


    /* =====================================================
       CONVERTIR NUMEROS
    ===================================================== */

    function numero(valor) {

        if (
            valor === null ||
            valor === undefined ||
            valor === ""
        ) {

            return null;

        }


        const n = Number(
            String(valor).replace(",", ".")
        );


        return Number.isFinite(n)
            ? n
            : null;

    }



    /* =====================================================
       FILTRAR SEXO
    ===================================================== */

    function filtrarSexo(datos) {

        return (datos || []).filter(

            function (fila) {

                return Number(fila.Sex)
                    === Number(sexoCDC);

            }

        );

    }



    /* =====================================================
       CREAR CURVAS CDC
    ===================================================== */

    function crearCurvas(datos) {


        const datosFiltrados =
            filtrarSexo(datos);


        return percentiles.map(

            function (percentil) {


                const puntos = [];


                datosFiltrados.forEach(

                    function (fila) {


                        const edad =
                            numero(
                                fila.Agemos
                            );


                        const valor =
                            numero(
                                fila[percentil]
                            );


                        if (
                            edad !== null &&
                            valor !== null
                        ) {

                            puntos.push({

                                x: edad,

                                y: valor

                            });

                        }

                    }

                );


                return {

                    label: percentil,

                    data: puntos,

                    borderWidth:
                        percentil === "P50"
                            ? 3
                            : 1,

                    pointRadius: 0,

                    pointHoverRadius: 4,

                    tension: 0.15,

                    fill: false

                };

            }

        );

    }



    /* =====================================================
       DATOS DEL PACIENTE
    ===================================================== */

    function crearPaciente(
        campo
    ) {


        const puntos = [];


        (datosPaciente || []).forEach(

            function (medicion) {


                const edad =
                    numero(
                        medicion.edad_meses
                    );


                const valor =
                    numero(
                        medicion[campo]
                    );


                if (
                    edad !== null &&
                    valor !== null &&
                    edad >= 0 &&
                    edad <= 36
                ) {


                    puntos.push({

                        x: edad,

                        y: valor

                    });

                }

            }

        );


        return {

            label: "Paciente",

            data: puntos,

            borderWidth: 4,

            pointRadius: 6,

            pointHoverRadius: 8,

            tension: 0.15,

            showLine: true,

            fill: false

        };

    }



    /* =====================================================
       OPCIONES
    ===================================================== */

    function opciones(
        titulo,
        ejeY
    ) {


        return {

            responsive: true,

            maintainAspectRatio: false,


            interaction: {

                mode: "nearest",

                intersect: false

            },


            scales: {


                x: {

                    type: "linear",

                    min: 0,

                    max: 36,


                    title: {

                        display: true,

                        text:
                            "Edad (meses)"

                    },


                    ticks: {

                        stepSize: 2

                    }

                },


                y: {

                    title: {

                        display: true,

                        text: ejeY

                    }

                }

            },


            plugins: {


                title: {

                    display: true,

                    text: titulo

                },


                legend: {

                    position:
                        "bottom"

                },


                tooltip: {

                    callbacks: {


                        title:
                            function (items) {


                                if (
                                    !items.length
                                ) {

                                    return "";

                                }


                                return (
                                    "Edad: " +
                                    Number(
                                        items[0]
                                            .parsed
                                            .x
                                    ).toFixed(1) +
                                    " meses"
                                );

                            },


                        label:
                            function (context) {


                                return (
                                    context.dataset.label +
                                    ": " +
                                    Number(
                                        context.parsed.y
                                    ).toFixed(2)
                                );

                            }

                    }

                }

            }

        };

    }



    /* =====================================================
       GRAFICA PESO
    ===================================================== */

    new Chart(

        document.getElementById(
            "graficaPeso"
        ),

        {

            type: "line",


            data: {

                datasets: [

                    ...crearCurvas(
                        datosCDCPeso
                    ),

                    crearPaciente(
                        "peso"
                    )

                ]

            },


            options: opciones(

                "Peso para la edad — CDC 0–36 meses",

                "Peso (kg)"

            )

        }

    );



    /* =====================================================
       GRAFICA TALLA
    ===================================================== */

    new Chart(

        document.getElementById(
            "graficaTalla"
        ),

        {

            type: "line",


            data: {

                datasets: [

                    ...crearCurvas(
                        datosCDCTalla
                    ),

                    crearPaciente(
                        "talla"
                    )

                ]

            },


            options: opciones(

                "Longitud para la edad — CDC 0–36 meses",

                "Longitud (cm)"

            )

        }

    );



    /* =====================================================
       GRAFICA PERIMETRO CEFALICO
    ===================================================== */

    new Chart(

        document.getElementById(
            "graficaPC"
        ),

        {

            type: "line",


            data: {

                datasets: [

                    ...crearCurvas(
                        datosCDCPC
                    ),

                    crearPaciente(
                        "pc"
                    )

                ]

            },


            options: opciones(

                "Perímetro cefálico para la edad — CDC 0–36 meses",

                "Perímetro cefálico (cm)"

            )

        }

    );


});