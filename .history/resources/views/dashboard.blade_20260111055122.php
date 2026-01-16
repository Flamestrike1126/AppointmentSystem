  window.addEventListener('beforeunload', () => {
        if (appointmentModal) appointmentModal.dispose();
        if (statusModal) statusModal.dispose();
    });