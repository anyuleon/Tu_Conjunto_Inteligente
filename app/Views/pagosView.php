<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Tu Conjunto Inteligente</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- FullCalendar CSS -->
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css' rel='stylesheet' />
    
    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --success-color: #198754;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --info-color: #0dcaf0;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .dashboard-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 30px;
            margin: 30px auto;
            max-width: 1400px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .stat-card {
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 150px;
            height: 150px;
            opacity: 0.1;
            border-radius: 50%;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .stat-card.primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .stat-card.success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
        }

        .stat-card.warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }

        .stat-card.info {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin: 10px 0;
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-icon {
            font-size: 3rem;
            opacity: 0.3;
            position: absolute;
            right: 20px;
            top: 20px;
        }

        .chart-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .calendar-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .payment-status {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border-radius: 15px;
            padding: 30px;
            color: white;
            margin-bottom: 20px;
        }

        .payment-amount {
            font-size: 3rem;
            font-weight: bold;
            margin: 20px 0;
        }

        .btn-pay {
            background: white;
            color: #f5576c;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: bold;
            transition: all 0.3s;
        }

        .btn-pay:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .quick-action {
            text-align: center;
            padding: 20px;
            border-radius: 15px;
            background: white;
            transition: all 0.3s;
            cursor: pointer;
            border: 2px solid transparent;
        }

        .quick-action:hover {
            border-color: var(--primary-color);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .quick-action i {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .notification-item {
            padding: 15px;
            border-left: 4px solid;
            margin-bottom: 10px;
            border-radius: 5px;
            background: #f8f9fa;
        }

        .notification-item.success {
            border-left-color: var(--success-color);
        }

        .notification-item.warning {
            border-left-color: var(--warning-color);
        }

        .notification-item.info {
            border-left-color: var(--info-color);
        }

        .welcome-banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .table-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .badge-paid {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
        }

        .badge-pending {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
        }

        .fc {
            border: none !important;
        }

        .fc-daygrid-day {
            transition: all 0.2s;
        }

        .fc-daygrid-day:hover {
            background: #f8f9fa;
        }

        .navbar-custom {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 15px 0;
            margin-bottom: 30px;
            border-radius: 15px;
        }
    </style>
</head>
<div class="container">
        <div class="dashboard-container">
            
            <!-- Banner de Bienvenida -->
            <div class="welcome-banner">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="mb-2">¡Bienvenido, Juan! 👋</h1>
                        <p class="mb-0">Apartamento 501 - Torre A</p>
                        <small>Última conexión: Hoy a las 10:30 AM</small>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="d-inline-block p-3 bg-white bg-opacity-25 rounded-circle">
                            <i class="bi bi-house-door fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tarjetas de Estadísticas -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stat-card primary">
                        <i class="bi bi-wallet2 stat-icon"></i>
                        <div class="stat-label">Saldo Pendiente</div>
                        <div class="stat-number">$0</div>
                        <small><i class="bi bi-check-circle me-1"></i>Al día con pagos</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card success">
                        <i class="bi bi-people stat-icon"></i>
                        <div class="stat-label">Visitantes Este Mes</div>
                        <div class="stat-number">24</div>
                        <small><i class="bi bi-arrow-up me-1"></i>+12% vs mes anterior</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card warning">
                        <i class="bi bi-calendar-check stat-icon"></i>
                        <div class="stat-label">Reservas Activas</div>
                        <div class="stat-number">3</div>
                        <small><i class="bi bi-calendar me-1"></i>Próxima: Mañana</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card info">
                        <i class="bi bi-exclamation-circle stat-icon"></i>
                        <div class="stat-label">Notificaciones</div>
                        <div class="stat-number">5</div>
                        <small><i class="bi bi-bell me-1"></i>2 sin leer</small>
                    </div>
                </div>
            </div>

            <!-- Estado de Pago del Mes -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="payment-status">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mb-2">Cuota de Administración</h4>
                                <p class="mb-0">Noviembre 2025</p>
                            </div>
                            <div>
                                <span class="badge bg-success fs-6 px-3 py-2">
                                    <i class="bi bi-check-circle me-1"></i>PAGADO
                                </span>
                            </div>
                        </div>
                        <div class="payment-amount">$320.000</div>
                        <div class="row">
                            <div class="col-6">
                                <small class="d-block opacity-75">Fecha de pago</small>
                                <strong>05/Nov/2025</strong>
                            </div>
                            <div class="col-6">
                                <small class="d-block opacity-75">Método de pago</small>
                                <strong>Transferencia</strong>
                            </div>
                        </div>
                        <hr class="my-3 opacity-25">
                        <div class="d-flex justify-content-between">
                            <button class="btn-pay">
                                <i class="bi bi-download me-2"></i>Descargar Recibo
                            </button>
                            <button class="btn btn-outline-light">
                                Ver Historial
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Próxima Cuota -->
                <div class="col-md-6">
                    <div class="chart-card h-100">
                        <h5 class="mb-3"><i class="bi bi-calendar3 me-2 text-primary"></i>Próxima Cuota</h5>
                        <div class="alert alert-info border-0">
                            <h4 class="alert-heading">Diciembre 2025</h4>
                            <p class="mb-2"><strong>Monto:</strong> $320.000</p>
                            <p class="mb-2"><strong>Vencimiento:</strong> 10 de Diciembre, 2025</p>
                            <hr>
                            <p class="mb-3"><i class="bi bi-info-circle me-2"></i>Faltan 26 días para el vencimiento</p>
                            <button class="btn btn-primary w-100">
                                <i class="bi bi-credit-card me-2"></i>Pagar Ahora
                            </button>
                        </div>
                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="bi bi-lightbulb me-1"></i>
                                <strong>Consejo:</strong> Paga antes del 5 y obtén 5% de descuento
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gráficos y Calendario -->
            <div class="row mb-4">
                <!-- Gráfico de Pagos -->
                <div class="col-md-8">
                    <div class="chart-card">
                        <h5 class="mb-4"><i class="bi bi-graph-up me-2 text-primary"></i>Histórico de Pagos (2025)</h5>
                        <canvas id="paymentsChart" height="80"></canvas>
                    </div>
                </div>

                <!-- Notificaciones Recientes -->
                <div class="col-md-4">
                    <div class="chart-card">
                        <h5 class="mb-3"><i class="bi bi-bell me-2 text-primary"></i>Notificaciones</h5>
                        <div style="max-height: 350px; overflow-y: auto;">
                            <div class="notification-item success">
                                <div class="d-flex justify-content-between">
                                    <strong>Pago Confirmado</strong>
                                    <small class="text-muted">Hace 2h</small>
                                </div>
                                <small>Tu pago de noviembre ha sido registrado exitosamente.</small>
                            </div>
                            <div class="notification-item info">
                                <div class="d-flex justify-content-between">
                                    <strong>Nueva Comunicación</strong>
                                    <small class="text-muted">Ayer</small>
                                </div>
                                <small>La junta directiva ha publicado un nuevo comunicado.</small>
                            </div>
                            <div class="notification-item warning">
                                <div class="d-flex justify-content-between">
                                    <strong>Reserva Próxima</strong>
                                    <small class="text-muted">Hace 1d</small>
                                </div>
                                <small>Tu reserva del salón social es mañana a las 2 PM.</small>
                            </div>
                            <div class="notification-item info">
                                <div class="d-flex justify-content-between">
                                    <strong>Mantenimiento</strong>
                                    <small class="text-muted">Hace 2d</small>
                                </div>
                                <small>Programado corte de agua el domingo de 8 AM a 12 PM.</small>
                            </div>
                            <div class="notification-item success">
                                <div class="d-flex justify-content-between">
                                    <strong>Visitante Autorizado</strong>
                                    <small class="text-muted">Hace 3d</small>
                                </div>
                                <small>María García fue autorizada para ingresar al conjunto.</small>
                            </div>
                        </div>
                        <button class="btn btn-outline-primary btn-sm w-100 mt-3">Ver Todas</button>
                    </div>
                </div>
            </div>

            <!-- Calendario de Reservas -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="calendar-card">
                        <h5 class="mb-4"><i class="bi bi-calendar-week me-2 text-primary"></i>Calendario de Reservas - Zonas Comunes</h5>
                        <div id="calendar"></div>
                    </div>
                </div>
            </div>

            <!-- Accesos Rápidos -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="mb-3"><i class="bi bi-lightning-charge me-2 text-primary"></i>Accesos Rápidos</h5>
                </div>
                <div class="col-md-3">
                    <div class="quick-action">
                        <i class="bi bi-calendar-plus"></i>
                        <div class="fw-bold mt-2">Reservar Zona</div>
                        <small class="text-muted">Salón, piscina, BBQ</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="quick-action">
                        <i class="bi bi-person-plus"></i>
                        <div class="fw-bold mt-2">Autorizar Visitante</div>
                        <small class="text-muted">Pre-registro de invitados</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="quick-action">
                        <i class="bi bi-tools"></i>
                        <div class="fw-bold mt-2">Solicitar Servicio</div>
                        <small class="text-muted">Mantenimiento, PQR</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="quick-action">
                        <i class="bi bi-chat-dots"></i>
                        <div class="fw-bold mt-2">Mensajes</div>
                        <small class="text-muted">Comunicación directa</small>
                    </div>
                </div>
            </div>

            <!-- Tabla de Historial de Pagos -->
            <div class="row">
                <div class="col-12">
                    <div class="table-card">
                        <h5 class="mb-4"><i class="bi bi-clock-history me-2 text-primary"></i>Historial de Transacciones</h5>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Concepto</th>
                                        <th>Monto</th>
                                        <th>Estado</th>
                                        <th>Método</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>05/Nov/2025</td>
                                        <td>Administración Noviembre</td>
                                        <td class="fw-bold text-success">$320.000</td>
                                        <td><span class="badge-paid">Pagado</span></td>
                                        <td>Transferencia</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-download"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>03/Oct/2025</td>
                                        <td>Administración Octubre</td>
                                        <td class="fw-bold text-success">$320.000</td>
                                        <td><span class="badge-paid">Pagado</span></td>
                                        <td>PSE</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-download"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>05/Sep/2025</td>
                                        <td>Administración Septiembre</td>
                                        <td class="fw-bold text-success">$320.000</td>
                                        <td><span class="badge-paid">Pagado</span></td>
                                        <td>Efectivo</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-download"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>02/Ago/2025</td>
                                        <td>Administración Agosto</td>
                                        <td class="fw-bold text-success">$320.000</td>
                                        <td><span class="badge-paid">Pagado</span></td>
                                        <td>Transferencia</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-download"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>01/Jul/2025</td>
                                        <td>Administración Julio</td>
                                        <td class="fw-bold text-success">$320.000</td>
                                        <td><span class="badge-paid">Pagado</span></td>
                                        <td>PSE</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-download"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Footer -->
    <div class="container mb-4">
        <div class="text-center text-white">
            <p class="mb-0">© 2025 Tu Conjunto Inteligente. Todos los derechos reservados.</p>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <!-- FullCalendar -->
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
    
    <script>
        // Gráfico de Pagos
        const ctx = document.getElementById('paymentsChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(102, 126, 234, 0.5)');
        gradient.addColorStop(1, 'rgba(118, 75, 162, 0.0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov'],
                datasets: [{
                    label: 'Pagos Realizados',
                    data: [320000, 320000, 320000, 320000, 320000, 320000, 320000, 320000, 320000, 320000, 320000],
                    borderColor: 'rgb(102, 126, 234)',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: 'rgb(102, 126, 234)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        padding: 12,
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: 'rgb(102, 126, 234)',
                        borderWidth: 1,
                        callbacks: {
                            label: function(context) {
                                return 'Pagado: $' + context.parsed.y.toLocaleString('es-CO');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + (value/1000) + 'k';
                            }
                        },
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Calendario de Reservas
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'es',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,listWeek'
                },
                buttonText: {
                    today: 'Hoy',
                    month: 'Mes',
                    week: 'Semana',
                    list: 'Lista'
                },
                events: [
                    {
                        title: 'Salón Social - Tu Reserva',
                        start: '2025-11-15T14:00:00',
                        end: '2025-11-15T18:00:00',
                        color: '#667eea'
                    },
                    {
                        title: 'BBQ - Tu Reserva',
                        start: '2025-11-20T12:00:00',
                        end: '2025-11-20T16:00:00',
                        color: '#667eea'
                    },
                    {
                        title: 'Piscina - Tu Reserva',
                        start: '2025-11-25T10:00:00',
                        end: '2025-11-25T14:00:00',
                        color: '#667eea'
                    },
                    {
                        title: 'Salón - Ocupado',
                        start: '2025-11-18T15:00:00',
                        color: '#dc3545'
                    },
                    {
                        title: 'BBQ - Ocupado',
                        start: '2025-11-22T18:00:00',
                        color: '#dc3545'
                    },
                    {
                        title: 'Mantenimiento General',
                        start: '2025-11-17',
                        color: '#ffc107'
                    }
                ],
                eventClick: function(info) {
                    alert('Reserva: ' + info.event.title + '\nHora: ' + info.event.start.toLocaleString('es-CO'));
                },
                height: 'auto'
            });
            calendar.render();
        });

        // Animación de contador para las estadísticas
        function animateValue(id, start, end, duration) {
            const obj = document.querySelector(id + ' .stat-number');
            if (!obj) return;
            
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                const value = Math.floor(progress * (end - start) + start);
                obj.innerHTML = value.toLocaleString('es-CO');
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                }
            };
            window.requestAnimationFrame(step);
        }

        // Animar las tarjetas al cargar
        window.addEventListener('load', function() {
            document.querySelectorAll('.stat-card').forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        card.style.transition = 'all 0.5s ease';
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 50);
                }, index * 100);
            });
        });
    </script>