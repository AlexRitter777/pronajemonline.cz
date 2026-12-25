export class AjaxProcessor {


    async changeUserPassword(password, new_password, new_password_repeat){

        return  await this.sendAjax('/user/change-password-ajax', {password, new_password, new_password_repeat});

    }

    sendAjax(url, data){

        return new Promise((resolve,reject)=>{

            $.ajax({
                url: url,
                method: 'post',
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: data

            })
                .done((response) => {

                    //console.log(response) //debugging
                    resolve(response);


                })
                .fail(() => {

                    console.log('Server response: "failed!"') //debugging
                    resolve(false);

                })

        })

    }


    async getOneRecordById(recordId, table) {

        return new Promise((resolve, reject) => {

            $.ajax({
                url: `ajax/${table}/${recordId}/get-one`,
                method: 'get',
                dataType: "json",
            })
            .done((response) => {
                // console.log(response) //debugging
                resolve(response);

            })
            .fail(() => {

                console.log('Server response: "failed!"') //debugging
                resolve(false);

            })

        })

    }
}
