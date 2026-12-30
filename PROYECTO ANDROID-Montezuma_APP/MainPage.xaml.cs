using ProyectoTurismoMontezuma.vistas;

namespace ProyectoTurismoMontezuma
{
    public partial class MainPage : ContentPage
    {
        

        public MainPage()
        {
            InitializeComponent();

            
        }

        private async void Login_BTN(object sender, EventArgs e)
        {
            await Navigation.PushAsync(new login());
        }

        private async void Register_BTN(object sender, EventArgs e)
        {
            await Navigation.PushAsync(new register());
        }
    }
}
