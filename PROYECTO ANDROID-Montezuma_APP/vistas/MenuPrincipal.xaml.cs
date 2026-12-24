using Microsoft.Maui.Controls;

namespace ProyectoTurismoMontezuma.vistas
{
    public partial class MenuPrincipal : ContentPage
    {
        public MenuPrincipal()
        {
            InitializeComponent();
        }

        private async void OnAtraccionesClicked(object sender, TappedEventArgs e)
        {
            // TODO: Navegar a la p�gina de Atracciones
            await DisplayAlert( "Navegacion", "Ir a Atracciones", "OK");
        }

        private async void OnTakeATourClicked(object sender, TappedEventArgs e)
        {
            // TODO: Navegar a la p�gina de Take-a-tour
            await DisplayAlert("Navegacion", "Ir a Take-a-tour", "OK");
        }

        private async void OnAyudaClicked(object sender, TappedEventArgs e)
        {
            // TODO: Navegar a la p�gina de Ayuda
            await DisplayAlert("Navegacion", "Ir a Ayuda", "OK");
        }

        private async void OnHistoriaClicked(object sender, TappedEventArgs e)
        {
            // TODO: Navegar a la p�gina de Historia
            await Navigation.PushAsync(new historia());
        }

        private async void OnEcologiaClicked(object sender, TappedEventArgs e)
        {
            // TODO: Navegar a la p�gina de Ecolog�a
           await Navigation.PushAsync(new ecologia());
        }

        private async void OnGeografiaClicked(object sender, TappedEventArgs e)
        {
            // TODO: Navegar a la p�gina de Geograf�a
            await Navigation.PushAsync(new geografía());
        }

        private async void OnSobreMontezumaClicked(object sender, TappedEventArgs e)
        {
            // TODO: Navegar a la p�gina de Sobre Montezuma
            await DisplayAlert("Navegacion", "Ir a Sobre Montezuma", "OK");
        }


        private async void OnInicioClicked(object sender, TappedEventArgs e)
        {
            // TODO: Navegar a Inicio (ya estamos aqu�)
            await DisplayAlert("Navegacion", "Ya estas en Inicio", "OK");
        }

        private async void OnTakeATourBottomClicked(object sender, TappedEventArgs e)
        {
            // TODO: Navegar a Take a Tour
            await DisplayAlert("Navegacion", "Ir a Take a Tour", "OK");
        }

        private async void OnMapaClicked(object sender, TappedEventArgs e)
        {
            // TODO: Navegar a Mapa
            await DisplayAlert("Navegacion", "Ir a Mapa", "OK");
        }

        private async void OnCuentaClicked(object sender, TappedEventArgs e)
        {
            // TODO: Navegar a Cuenta
            await DisplayAlert("Navegacion", "Ir a Cuenta", "OK");
        }
    }
}
