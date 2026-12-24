namespace ProyectoTurismoMontezuma.vistas;

public partial class register : ContentPage
{
    public register()
    {
        InitializeComponent();
    }

    private async void login(object sender, EventArgs e)
    {
        await Navigation.PushAsync(new login());
    }
}