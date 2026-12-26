export class DatabaseWrapper{

    formName;

    constructor(formName) {
        this.formData = this.getInputValues(formName);
        this.formName = formName;
        this.token = $('meta[name="csrf-token"]').attr('content');
    }

    /**
     * Saves data from _formData to database
     * @returns {Promise<unknown>}
     */
    saveToDatabase(){

        return new Promise(async (resolve) => {

            let saveResult = await this.sendAjaxRequest(this.formName).catch((e) => {
                console.error(e);
                this.getServerErrorMessage();
                return false;
            })

            if(!saveResult){
                resolve(false);

            }

            resolve(saveResult);


        } )


    }




    sendAjaxRequest(name){

        return new Promise((resolve,reject)=>{

            $.ajax({
                url: this.getSaveModalUrl(name),
                method: 'post',
                headers: {
                    'X-CSRF-TOKEN': this.token
                },
                dataType: "json",
                data: this.formData

            })
                .done((response) => {

                    resolve(response);


                })
                .fail(() => {

                    resolve(false);
                })

        })




    }


    getSaveModalUrl(name){
        switch (name) {
            case 'property':
                return 'ajax/properties/store';
            case 'landlord':
                return 'ajax/landlords/store';
            case 'tenant':
                return 'ajax/tenants/store';
            case 'admin':
                return 'ajax/admins/store';
            case 'elsupplier':
                return 'ajax/elsuppliers/store';

        }
    }



    /**
     *
     * Finds all input fields in form exclude buttons, submits, resets.
     * Get values from each input field
     * Creates and returns object with these values
     *
     * @param formName
     * @returns {{}}
     */
    getInputValues(formName){

        let result = {};
        let inputs = ($("form[name*='" + formName + "']" ).children().find('input, textarea').not(':input[type=button], :input[type=submit], :input[type=reset]'));

        for (let i=0; i < inputs.length; i++){

            result[$(inputs[i]).prop('id')] = $(inputs[i]).val();

        }

        return result;

    }


    getServerErrorMessage(){

        $(".modal_errors_field").append(
            '<p class = "errors">Server connection error! Please try again later!</p>'
        );

    }

}
