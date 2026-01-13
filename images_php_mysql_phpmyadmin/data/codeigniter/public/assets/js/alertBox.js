const btnVendeur = document.getElementById('devenir-vendeur');

if (btnVendeur) {
    btnVendeur.addEventListener('click', function(e) {
        e.preventDefault(); 
        const form = document.getElementById('devenir-vendeur-form');
            
        Swal.fire({
            title: 'Devenir Vendeur ?',
            text: 'Voulez-vous vraiment devenir vendeur ?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f00',
            cancelButtonColor: '#08f',
            confirmButtonText: 'Oui',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
}