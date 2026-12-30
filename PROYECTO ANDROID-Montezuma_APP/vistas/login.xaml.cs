
using System.Drawing;

namespace ProyectoTurismoMontezuma.vistas;

public partial class login : ContentPage
{
	public login()
	{
		InitializeComponent();
        btnLogin.Clicked += BtnIr_Clicked;

    }

    private async void BtnIr_Clicked(object? sender, EventArgs e)
    {
        if ((usr.Text == "Admin") && (pwd.Text == "123"))
        {
            usr.Text = "";
            pwd.Text = "";
            await Navigation.PushAsync(new MenuPrincipal());
        }
        else
        {
            await DisplayAlert("Error", "Acceso no autorizado", "OK");
        }
    }
}