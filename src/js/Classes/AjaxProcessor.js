export class AjaxProcessor {


    /**
     * Send to server async request for processing in database.
     * Send database record Id, field name, table name
     * Like an answer we are expected to receive specific field value
     *
     * @param id
     * @param field
     * @param table
     * @returns {Promise<unknown>}
     */

    getFieldValueById (id, field, table){

        return new Promise((resolve, reject)=>{

            $.ajax({
                url: 'user/data/get-item-value',
                method: 'post',
                dataType: "json",
                data: {id, field, table}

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

    deleteRecord(controller, table, recordId){

        return new Promise((resolve,reject)=>{

            $.ajax({
                url: `user/${controller}/ajax-delete`,
                method: 'post',
                dataType: "json",
                data: {recordId, table}

            })
                .done((response) => {

                    console.log(response) //debugging
                    resolve(response);


                })
                .fail(() => {

                    console.log('Server response: "failed!"') //debugging
                    resolve(false);

                })

        })



    }

    getUniqValues(table, column){

        return new Promise((resolve,reject)=>{

            $.ajax({
                url: `user/data/get-uniq-values`,
                method: 'post',
                dataType: "json",
                data: {table, column}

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
